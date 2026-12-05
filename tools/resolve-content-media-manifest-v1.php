<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$library = $root . '/storage/content-library';
$wantedFile = $library . '/media-archive-manifest.txt';
$indexFile = $library . '/archive-index.txt';

$wanted = file($wantedFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$indexed = file($indexFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
$lookup = [];
foreach ($indexed as $path) {
    $lookup[ltrim($path, "\xEF\xBB\xBF")] = true;
}

$found = [];
$missing = [];
foreach ($wanted as $path) {
    if (isset($lookup[$path])) {
        $found[] = $path;
    } else {
        $missing[] = $path;
    }
}

file_put_contents($library . '/media-found-manifest.txt', implode(PHP_EOL, $found) . PHP_EOL);
file_put_contents($library . '/media-missing-manifest.txt', implode(PHP_EOL, $missing) . ($missing ? PHP_EOL : ''));

printf(
    "Media manifest resolved: %d found in backup, %d not present in backup.\n",
    count($found),
    count($missing)
);
