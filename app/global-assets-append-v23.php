<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v22.php';
$scriptV23 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV23 = (string)($_SERVER['REQUEST_URI'] ?? '');
$isApiV23 = str_contains($scriptV23, '/api/') || str_contains($uriV23, '/api/');
if (PHP_SAPI !== 'cli' && !$isApiV23 && !str_contains($scriptV23, '/control-center/') && !str_contains($uriV23, '/control-center/')): ?>
<script src="/assets/js/taxi-booking-submit-v2.js?v=20260704-01"></script>
<?php endif;
