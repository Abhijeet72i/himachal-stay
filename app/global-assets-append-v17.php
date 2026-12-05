<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v16.php';
$scriptV17 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV17 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV17 = str_contains($scriptV17, '/api/') || str_contains($uriV17, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV17 && (str_contains($scriptV17, '/control-center/') || str_contains($uriV17, '/control-center/'))): ?>
<script src="/assets/js/admin-review-nav-v2.js?v=20260704-01"></script>
<?php elseif (PHP_SAPI !== 'cli' && !$isApiV17): ?>
<link rel="stylesheet" href="/assets/css/site-search-v3.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/live-booking-calendar-v12.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/tour-detail-workflows-v4.css?v=20260704-01">
<script src="/assets/js/site-search-v3.js?v=20260704-01"></script>
<script src="/assets/js/live-booking-calendar-v12.js?v=20260704-01"></script>
<script src="/assets/js/tour-detail-workflows-v4.js?v=20260704-01"></script>
<?php endif;
