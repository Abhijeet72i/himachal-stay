<?php
declare(strict_types=1);

$hsConfig = require __DIR__ . '/config.php';
date_default_timezone_set($hsConfig['app']['timezone']);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($hsConfig['app']['session_name']);
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

function hs_db(): PDO
{
    static $pdo;
    global $hsConfig;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $db = $hsConfig['db'];
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $safeName = preg_replace('/[^a-zA-Z0-9_]/', '', $db['name']);
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $db['host'], $db['port'], $safeName);
    try {
        $pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
    } catch (PDOException $e) {
        $base = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $db['host'], $db['port']);
        $server = new PDO($base, $db['user'], $db['pass'], $options);
        $server->exec("CREATE DATABASE IF NOT EXISTS `$safeName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO($dsn, $db['user'], $db['pass'], $options);
    }
    $exists = $pdo->query("SHOW TABLES LIKE 'admins'")->fetchColumn();
    if (!$exists) {
        $schema = file_get_contents(__DIR__ . '/schema.sql');
        $pdo->exec($schema);
    }
    return $pdo;
}

function hs_e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function hs_csrf(): string
{
    if (empty($_SESSION['hs_csrf'])) {
        $_SESSION['hs_csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['hs_csrf'];
}

function hs_check_csrf(): void
{
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($token) || !hash_equals(hs_csrf(), $token)) {
        http_response_code(419);
        exit('Security token expired. Refresh the page and try again.');
    }
}

function hs_admin(): ?array
{
    if (empty($_SESSION['hs_admin_id'])) {
        return null;
    }
    $stmt = hs_db()->prepare('SELECT id, name, email FROM admins WHERE id = ?');
    $stmt->execute([(int)$_SESSION['hs_admin_id']]);
    return $stmt->fetch() ?: null;
}

function hs_require_admin(): array
{
    $admin = hs_admin();
    if (!$admin) {
        header('Location: index.php');
        exit;
    }
    return $admin;
}

function hs_setting(string $key, string $default = ''): string
{
    $stmt = hs_db()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value === false ? $default : (string)$value;
}

function hs_set_setting(string $key, string $value, bool $secret = false): void
{
    $stmt = hs_db()->prepare(
        'INSERT INTO settings (setting_key, setting_value, is_secret) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), is_secret = VALUES(is_secret)'
    );
    $stmt->execute([$key, $value, $secret ? 1 : 0]);
}

function hs_json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function hs_http_post(string $url, array $headers, string $body): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 12,
        CURLOPT_CONNECTTIMEOUT => 5,
    ]);
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    return ['ok' => $error === '' && $code >= 200 && $code < 300, 'code' => $code, 'body' => (string)$response, 'error' => $error];
}

function hs_queue_integration(int $leadId, string $channel, array $payload): int
{
    $stmt = hs_db()->prepare('INSERT INTO integration_queue (lead_id, channel, payload_json) VALUES (?, ?, ?)');
    $stmt->execute([$leadId, $channel, json_encode($payload, JSON_UNESCAPED_UNICODE)]);
    return (int)hs_db()->lastInsertId();
}

function hs_process_queue_item(int $queueId): bool
{
    $stmt = hs_db()->prepare('SELECT q.*, l.* FROM integration_queue q JOIN leads l ON l.id = q.lead_id WHERE q.id = ?');
    $stmt->execute([$queueId]);
    $row = $stmt->fetch();
    if (!$row) {
        return false;
    }
    $ok = false;
    $error = '';
    $payload = json_decode($row['payload_json'], true) ?: [];

    if ($row['channel'] === 'email') {
        if (hs_setting('email_enabled') !== '1') {
            $error = 'Email delivery is not enabled.';
        } else {
            $to = hs_setting('notification_emails');
            $subject = 'New ' . ($row['service'] ?: 'website') . ' lead: ' . $row['name'];
            $body = "New lead #{$row['lead_id']}\nName: {$row['name']}\nEmail: {$row['email']}\nPhone: {$row['phone']}\nService: {$row['service']}\nDestination: {$row['destination']}\nMessage: {$row['message']}";
            $headers = 'From: ' . hs_setting('email_from', 'Info@himachalstay.in') . "\r\nContent-Type: text/plain; charset=UTF-8";
            $ok = @mail($to, $subject, $body, $headers);
            if (!$ok) {
                $error = 'PHP mail transport could not deliver the message.';
            }
        }
    } elseif ($row['channel'] === 'hubspot') {
        $token = hs_setting('hubspot_token');
        if (hs_setting('hubspot_enabled') !== '1' || $token === '') {
            $error = 'HubSpot is not configured.';
        } elseif (empty($row['email'])) {
            $error = 'HubSpot contact requires an email address.';
        } else {
            $parts = preg_split('/\s+/', trim($row['name']), 2);
            $data = ['properties' => [
                'email' => $row['email'],
                'firstname' => $parts[0] ?? '',
                'lastname' => $parts[1] ?? '',
                'phone' => $row['phone'] ?? '',
                'message' => trim(($row['service'] ?? '') . ' | ' . ($row['destination'] ?? '') . ' | ' . ($row['message'] ?? '')),
            ]];
            $result = hs_http_post(
                'https://api.hubapi.com/crm/v3/objects/contacts',
                ['Authorization: Bearer ' . $token, 'Content-Type: application/json'],
                json_encode($data)
            );
            $ok = $result['ok'] || $result['code'] === 409;
            $error = $ok ? '' : ('HubSpot HTTP ' . $result['code'] . ': ' . ($result['error'] ?: $result['body']));
            if ($result['ok']) {
                $decoded = json_decode($result['body'], true);
                if (!empty($decoded['id'])) {
                    hs_db()->prepare('UPDATE leads SET hubspot_id = ? WHERE id = ?')->execute([$decoded['id'], $row['lead_id']]);
                }
            }
        }
    } elseif ($row['channel'] === 'google_sheets') {
        $url = hs_setting('google_sheets_webhook');
        if (hs_setting('google_sheets_enabled') !== '1' || $url === '') {
            $error = 'Google Sheets webhook is not configured.';
        } else {
            $result = hs_http_post($url, ['Content-Type: application/json'], json_encode([
                'id' => $row['lead_id'], 'created_at' => $row['created_at'], 'name' => $row['name'],
                'email' => $row['email'], 'phone' => $row['phone'], 'source' => $row['source'],
                'service' => $row['service'], 'destination' => $row['destination'], 'message' => $row['message'],
            ]));
            $ok = $result['ok'];
            $error = $ok ? '' : ('Google Sheets HTTP ' . $result['code'] . ': ' . ($result['error'] ?: $result['body']));
        }
    }

    $update = hs_db()->prepare(
        "UPDATE integration_queue SET status = ?, attempts = attempts + 1, last_error = ?, processed_at = IF(? = 'sent', NOW(), processed_at) WHERE id = ?"
    );
    $update->execute([$ok ? 'sent' : 'failed', mb_substr($error, 0, 2000), $ok ? 'sent' : 'failed', $queueId]);
    return $ok;
}

function hs_dispatch_lead(int $leadId): void
{
    foreach (['email', 'hubspot', 'google_sheets'] as $channel) {
        $id = hs_queue_integration($leadId, $channel, ['lead_id' => $leadId]);
        hs_process_queue_item($id);
    }
}
