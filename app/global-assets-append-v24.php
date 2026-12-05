<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v23.php';
$scriptV24 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV24 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV24 = str_contains($scriptV24, '/api/') || str_contains($uriV24, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV24 && !str_contains($scriptV24, '/control-center/') && !str_contains($uriV24, '/control-center/')): ?>
<link rel="stylesheet" href="/assets/css/taxi-destination-content-v3.css?v=20260705-01">
<script src="/assets/js/taxi-destination-content-v3.js?v=20260705-01"></script>
<?php endif;
