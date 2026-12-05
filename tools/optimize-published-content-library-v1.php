<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/published-content-library-v1.php';

$root = dirname(__DIR__);
$directory = $root . '/storage/content-library';
$flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR;

foreach (['blogs', 'glossary'] as $name) {
    $path = $directory . '/' . $name . '.json';
    $records = json_decode((string)file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    $before = filesize($path) ?: 0;
    foreach ($records as &$record) {
        $record['content_html'] = hs_rewrite_published_html_v1((string)($record['content_html'] ?? ''));
        $record['excerpt_html'] = hs_rewrite_published_html_v1((string)($record['excerpt_html'] ?? ''));
    }
    unset($record);
    file_put_contents($path, json_encode($records, $flags));
    clearstatcache(true, $path);
    printf("%s optimized: %d -> %d bytes\n", $name, $before, filesize($path) ?: 0);
}

