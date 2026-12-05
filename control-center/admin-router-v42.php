<?php
declare(strict_types=1);

$uriV42 = (string)($_SERVER['REQUEST_URI'] ?? '');
if (
    PHP_SAPI !== 'cli' &&
    !str_starts_with($uriV42, '/control-center/') &&
    !str_starts_with($uriV42, '/api/')
) {
    require_once dirname(__DIR__) . '/app/schema-conditional-event-v8.php';
    ob_start(static fn(string $html): string => hs_schema_add_visible_event_v8($html));
}

require __DIR__ . '/admin-router-v41.php';
