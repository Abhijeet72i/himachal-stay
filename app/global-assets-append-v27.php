<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v25.php';
$scriptV27 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV27 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV27 = str_contains($scriptV27, '/api/') || str_contains($uriV27, '/api/');
if (
    PHP_SAPI !== 'cli' &&
    !$isApiV27 &&
    !str_contains($scriptV27, '/control-center/') &&
    !str_contains($uriV27, '/control-center/')
): ?>
<link rel="stylesheet" href="/assets/css/sitewide-booking-calendar-v14.css?v=20260705-02">
<script src="/assets/js/sitewide-booking-calendar-v15.js?v=20260705-02"></script>
<?php endif;

