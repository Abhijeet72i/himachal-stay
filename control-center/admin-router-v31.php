<?php
declare(strict_types=1);

$requestPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if ($requestPath === '/control-center/notifications.php') {
    require __DIR__ . '/notifications-v2.php';
    exit;
}
if (in_array($requestPath, ['/glossary','/glossary/','/glossary.php'], true)) {
    http_response_code(200);
    ob_start();
    require dirname(__DIR__) . '/glossary-published-v4.php';
    $html = (string)ob_get_clean();
    $html = str_replace('<head>', '<head><base href="/"><link rel="canonical" href="/glossary/">', $html);
    $assets = '<link rel="stylesheet" href="/assets/css/glossary-gofly-v2.css?v=20260704-03">' .
        '<script src="/assets/js/glossary-gofly-v2.js?v=20260704-03"></script>';
    echo str_replace('</body>', $assets . '</body>', $html);
    require dirname(__DIR__) . '/app/global-assets-append-v19.php';
    exit;
}
if (preg_match('#^/glossary/([a-z0-9-]+)/?$#', $requestPath, $match)) {
    http_response_code(200);
    $_GET['term'] = $match[1];
    ob_start();
    require dirname(__DIR__) . '/glossary-detail-v4.php';
    $html = (string)ob_get_clean();
    $html = str_replace('<head>', '<head><base href="/"><link rel="canonical" href="/glossary/' . htmlspecialchars($match[1], ENT_QUOTES, 'UTF-8') . '/">', $html);
    echo $html;
    require dirname(__DIR__) . '/app/global-assets-append-v19.php';
    exit;
}

require __DIR__ . '/admin-router-v29.php';
