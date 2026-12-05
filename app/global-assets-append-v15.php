<?php
declare(strict_types=1);
require __DIR__ . '/global-assets-append-v14.php';
$scriptV15 = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uriV15 = (string)($_SERVER['REQUEST_URI'] ?? '');
if (
    PHP_SAPI !== 'cli' &&
    (str_contains($scriptV15, '/control-center/') || str_contains($uriV15, '/control-center/')) &&
    !str_contains($scriptV15, '/control-center/notifications.php') &&
    !str_contains($uriV15, '/api/')
): ?>
<script src="/assets/js/admin-notification-read-fix-v2.js?v=20260704-01"></script>
<?php endif;
