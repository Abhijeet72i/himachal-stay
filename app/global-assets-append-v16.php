<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v15.php';
$scriptV16 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV16 = (string)($_SERVER['REQUEST_URI'] ?? '');
if (
    PHP_SAPI !== 'cli' &&
    (str_contains($scriptV16, '/control-center/') || str_contains($uriV16, '/control-center/')) &&
    !str_contains($scriptV16, '/control-center/notifications.php') &&
    !str_contains($scriptV16, '/control-center/transaction-receipt.php') &&
    !str_contains($uriV16, '/api/')
): ?>
<link rel="stylesheet" href="/assets/css/admin-table-pagination-v3.css?v=20260704-01">
<script src="/assets/js/admin-table-pagination-v3.js?v=20260704-01"></script>
<?php endif;
