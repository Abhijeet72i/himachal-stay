<?php
declare(strict_types=1);

$pathV33 = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptV33 = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');

if (
    PHP_SAPI === 'cli'
    || str_starts_with($pathV33, '/control-center')
    || str_contains($scriptV33, '/control-center/')
    || str_starts_with($pathV33, '/api/')
    || str_starts_with($pathV33, '/database/')
) {
    return;
}

require __DIR__ . '/global-assets-append-v32.php';
