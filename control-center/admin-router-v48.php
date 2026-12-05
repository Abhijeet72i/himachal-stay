<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$trimmed = rtrim($path, '/') ?: '/';
$isHotelLanding = in_array($trimmed, ['/hotel', '/hotels', '/hotel.php', '/hotels.php'], true);
$isBlogDetail = $path === '/blog-details.php' || preg_match('#^/blog/([^/]+)/?$#', $path, $blogMatch);

if ($isHotelLanding || $isBlogDetail) {
    require_once __DIR__ . '/../app/schema-conditional-event-v8.php';
    require_once __DIR__ . '/../app/schema-generator-v8.php';
    ob_start('hs_schema_conditional_event_v8');
    ob_start('hs_schema_inject_v8');

    if ($isHotelLanding) {
        http_response_code(200);
        require __DIR__ . '/../hotel-landing-v1.php';
        exit;
    }

    $_GET['slug'] = $path === '/blog-details.php'
        ? (string) ($_GET['slug'] ?? $_GET['post'] ?? '')
        : rawurldecode((string) ($blogMatch[1] ?? ''));
    http_response_code(200);
    require __DIR__ . '/../published-blog-detail-v2.php';
    exit;
}

require __DIR__ . '/admin-router-v47.php';
