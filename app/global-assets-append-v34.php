<?php
declare(strict_types=1);

$pathV34 = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptV34 = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
$isAdminV34 = str_starts_with($pathV34, '/control-center') || str_contains($scriptV34, '/control-center/');

if (PHP_SAPI === 'cli' || str_starts_with($pathV34, '/api/') || str_starts_with($pathV34, '/database/')) {
    return;
}

if ($isAdminV34) {
    require __DIR__ . '/admin-assets-output-v7.php';
    ?>
<script src="/assets/js/admin-notification-read-fix-v2.js?v=20260704-01"></script>
<?php
    return;
}

require __DIR__ . '/global-assets-append-v32.php';
