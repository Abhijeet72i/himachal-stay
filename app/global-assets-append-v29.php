<?php
declare(strict_types=1);

require __DIR__ . '/global-assets-append-v27.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isPublic = !str_starts_with($path, '/control-center')
    && !str_starts_with($path, '/api/')
    && !str_starts_with($path, '/database/');
$needsTaxiFix = $path === '/' || $path === '/index.php' || $path === '/tour-category.php';

if ($isPublic && $needsTaxiFix):
?>
<link rel="stylesheet" href="/assets/css/taxi-layout-fix-v5.css?v=<?= (int) (@filemtime(__DIR__ . '/../assets/css/taxi-layout-fix-v5.css') ?: 1) ?>">
<?php
endif;

if ($isPublic && ($path === '/' || $path === '/index.php')):
?>
<script src="/assets/js/hotel-search-route-v2.js?v=<?= (int) (@filemtime(__DIR__ . '/../assets/js/hotel-search-route-v2.js') ?: 1) ?>"></script>
<?php
endif;
