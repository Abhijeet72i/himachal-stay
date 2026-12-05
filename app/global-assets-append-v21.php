<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v20.php';
$scriptV21 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV21 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV21 = str_contains($scriptV21, '/api/') || str_contains($uriV21, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV21 && !str_contains($scriptV21, '/control-center/') && !str_contains($uriV21, '/control-center/')): ?>
<link rel="stylesheet" href="/assets/css/live-booking-calendar-v13.css?v=20260704-01">
<script src="/assets/js/live-booking-calendar-v13.js?v=20260704-01"></script>
<?php endif;
