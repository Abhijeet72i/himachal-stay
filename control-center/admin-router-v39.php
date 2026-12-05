<?php
declare(strict_types=1);

$uriV39 = (string)($_SERVER['REQUEST_URI'] ?? '');
if (
    PHP_SAPI !== 'cli' &&
    !str_starts_with($uriV39, '/control-center/') &&
    !str_starts_with($uriV39, '/api/')
) {
    require_once dirname(__DIR__) . '/app/schema-generator-v5.php';
    ob_start(static fn(string $html): string => hs_schema_inject_html_v5($html));
}

require __DIR__ . '/admin-router-v34.php';
