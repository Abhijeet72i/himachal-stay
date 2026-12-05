<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$trimmed = rtrim($path, '/') ?: '/';
$isHotelLanding = in_array($trimmed, ['/hotel', '/hotels', '/hotel.php', '/hotels.php'], true);
$isBlogDetail = $path === '/blog-details.php' || preg_match('#^/blog/([^/]+)/?$#', $path, $blogMatch);

if ($isHotelLanding || $isBlogDetail) {
    require_once dirname(__DIR__) . '/app/schema-conditional-event-v8.php';
    require_once dirname(__DIR__) . '/app/schema-generator-v8.php';
    ob_start(static fn (string $html): string => hs_schema_add_visible_event_v8($html));
    ob_start(static fn (string $html): string => hs_schema_inject_html_v8($html));

    if ($isHotelLanding) {
        http_response_code(200);
        require dirname(__DIR__) . '/hotel-landing-v1.php';
        exit;
    }

    $_GET['slug'] = $path === '/blog-details.php'
        ? (string) ($_GET['slug'] ?? $_GET['post'] ?? '')
        : rawurldecode((string) ($blogMatch[1] ?? ''));
    http_response_code(200);
    require dirname(__DIR__) . '/published-blog-detail-v2.php';
    exit;
}

require __DIR__ . '/admin-router-v47.php';
