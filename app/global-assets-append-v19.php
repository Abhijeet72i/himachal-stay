<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v18.php';
$scriptV19 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV19 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV19 = str_contains($scriptV19, '/api/') || str_contains($uriV19, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV19 && !str_contains($scriptV19, '/control-center/') && !str_contains($uriV19, '/control-center/')): ?>
<link rel="stylesheet" href="/assets/css/destination-package-prices-v12.css?v=20260704-01">
<script src="/assets/js/destination-package-prices-v12.js?v=20260704-01"></script>
<?php endif;
