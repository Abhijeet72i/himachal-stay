<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v21.php';
$scriptV22 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV22 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV22 = str_contains($scriptV22, '/api/') || str_contains($uriV22, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV22 && !str_contains($scriptV22, '/control-center/') && !str_contains($uriV22, '/control-center/')): ?>
<link rel="stylesheet" href="/assets/css/taxi-booking-system-v1.css?v=20260704-01">
<script src="/assets/js/taxi-booking-system-v1.js?v=20260704-01"></script>
<?php endif;
