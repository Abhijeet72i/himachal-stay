<?php
declare(strict_types=1);

$uriV37 = (string)($_SERVER['REQUEST_URI'] ?? '');
if (
    PHP_SAPI !== 'cli' &&
    !str_starts_with($uriV37, '/control-center/') &&
    !str_starts_with($uriV37, '/api/')
) {
    require_once dirname(__DIR__) . '/app/schema-generator-v3.php';
    ob_start(static fn(string $html): string => hs_schema_inject_html_v3($html));
}

require __DIR__ . '/admin-router-v34.php';
