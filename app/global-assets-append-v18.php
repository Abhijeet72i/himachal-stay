<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v17.php';
$scriptV18 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV18 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV18 = str_contains($scriptV18, '/api/') || str_contains($uriV18, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV18 && !str_contains($scriptV18, '/control-center/') && !str_contains($uriV18, '/control-center/')): ?>
<link rel="stylesheet" href="/assets/css/glossary-polish-v5.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/tour-package-tooltips-v5.css?v=20260704-01">
<script src="/assets/js/tour-package-tooltips-v5.js?v=20260704-01"></script>
<?php endif;
