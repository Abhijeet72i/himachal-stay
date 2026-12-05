<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v25.php';
$scriptV26 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV26 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV26 = str_contains($scriptV26, '/api/') || str_contains($uriV26, '/api/');
if (
    PHP_SAPI !== 'cli' &&
    !$isApiV26 &&
    !str_contains($scriptV26, '/control-center/') &&
    !str_contains($uriV26, '/control-center/')
): ?>
<link rel="stylesheet" href="/assets/css/sitewide-booking-calendar-v14.css?v=20260705-01">
<script src="/assets/js/sitewide-booking-calendar-v14.js?v=20260705-01"></script>
<?php endif;

