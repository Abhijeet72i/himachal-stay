<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v19.php';
$scriptV20 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV20 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV20 = str_contains($scriptV20, '/api/') || str_contains($uriV20, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV20 && !str_contains($scriptV20, '/control-center/') && !str_contains($uriV20, '/control-center/')): ?>
<link rel="stylesheet" href="/assets/css/tour-package-tooltips-v6.css?v=20260704-01">
<?php endif;
