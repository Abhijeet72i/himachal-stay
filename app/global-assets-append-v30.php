<?php
declare(strict_types=1);

require __DIR__ . '/global-assets-append-v25.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$trimmed = rtrim($path, '/') ?: '/';
$isPublic = !str_starts_with($path, '/control-center')
    && !str_starts_with($path, '/api/')
    && !str_starts_with($path, '/database/');
$isBlog = $path === '/blog.php' || $path === '/blog/' || $path === '/blog-details.php' || str_starts_with($path, '/blog/');
$isHotel = in_array($trimmed, ['/hotel', '/hotels', '/hotel.php', '/hotels.php'], true);
$needsTaxiFix = $path === '/' || $path === '/index.php' || $path === '/tour-category.php';

if ($isPublic && !$isBlog && !$isHotel):
?>
<link rel="stylesheet" href="/assets/css/sitewide-booking-calendar-v14.css?v=20260705-02">
<script src="/assets/js/sitewide-booking-calendar-v15.js?v=20260705-02"></script>
<?php
endif;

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
