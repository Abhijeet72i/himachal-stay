<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v24.php';
$scriptV25 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV25 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV25 = str_contains($scriptV25, '/api/') || str_contains($uriV25, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV25 && !str_contains($scriptV25, '/control-center/') && !str_contains($uriV25, '/control-center/')): ?>
<script src="/assets/js/taxi-section-order-v4.js?v=20260705-01"></script>
<?php endif;
