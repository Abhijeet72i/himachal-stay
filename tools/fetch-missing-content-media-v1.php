<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$manifest = $root . '/storage/content-library/media-missing-manifest.txt';
$lines = file($manifest, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$prefix = './domains/himachalstay.in/public_html/wp-content/uploads/';
$downloaded = 0;
$existing = 0;
$failed = [];
$context = stream_context_create([
    'http' => [
        'timeout' => 30,
        'follow_location' => 1,
        'user_agent' => 'HimachalStayContentMigration/1.0',
    ],
    'ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
    ],
]);

foreach ($lines as $archivePath) {
    if (!str_starts_with($archivePath, $prefix)) {
        continue;
    }
    $relative = substr($archivePath, strlen($prefix));
    $destination = $root . '/content-media/' . $relative;
    if (is_file($destination) && filesize($destination) > 0) {
        $existing++;
        continue;
    }
    $directory = dirname($destination);
    if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
        $failed[] = $relative . ' (directory)';
        continue;
    }
    $url = 'https://himachalstay.in/wp-content/uploads/' .
        implode('/', array_map('rawurlencode', explode('/', $relative)));
    $data = @file_get_contents($url, false, $context);
    if (!is_string($data) || strlen($data) < 32) {
        $failed[] = $relative;
        continue;
    }
    file_put_contents($destination, $data);
    $downloaded++;
}

file_put_contents(
    $root . '/storage/content-library/media-still-missing.txt',
    implode(PHP_EOL, $failed) . ($failed ? PHP_EOL : '')
);
printf(
    "Missing media pass: %d downloaded, %d already present, %d unavailable.\n",
    $downloaded,
    $existing,
    count($failed)
);
exit($failed ? 1 : 0);

