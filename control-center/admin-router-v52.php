<?php
declare(strict_types=1);

function hs_nested_assets_v52(string $html, string $type): string
{
    if (!str_contains($html, '<base ')) {
        $html = preg_replace('#<head(\s*)>#i', '<head$1><base href="/">', $html, 1) ?? $html;
    }
    $links = '<link rel="stylesheet" href="/assets/css/content-gofly-theme-v1.css?v=20260705-01">';
    if ($type === 'blog') {
        $links .= '<link rel="stylesheet" href="/assets/css/blog-gofly-palette-v2.css?v=20260705-01">';
    }
    $html = str_ireplace('</head>', $links . '</head>', $html);
    return $html;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$trimmed = rtrim($path, '/') ?: '/';
$isHotelLanding = in_array($trimmed, ['/hotel', '/hotels', '/hotel.php', '/hotels.php'], true);
$isHotelDetail = preg_match('#^/hotel/([^/]+)/?$#', $path, $hotelMatch) && !$isHotelLanding;
$isLegacyHotelDetail = $path === '/hotel-details.php';
$isBlogDetail = $path === '/blog-details.php' || preg_match('#^/blog/([^/]+)/?$#', $path, $blogMatch);

if ($path === '/blog-details.php' && trim((string)($_GET['slug'] ?? $_GET['post'] ?? '')) === '') {
    header('Location: /blog.php', true, 302);
    exit;
}

if ($isHotelLanding || $isHotelDetail || $isLegacyHotelDetail || $isBlogDetail) {
    require_once dirname(__DIR__) . '/app/schema-conditional-event-v8.php';
    require_once dirname(__DIR__) . '/app/schema-generator-v8.php';
    $type = $isBlogDetail ? 'blog' : 'hotel';
    ob_start(static fn(string $html): string => hs_nested_assets_v52($html, $type));
    ob_start(static fn(string $html): string => hs_schema_add_visible_event_v8($html));
    ob_start(static fn(string $html): string => hs_schema_inject_html_v8($html));

    if ($isHotelLanding) {
        http_response_code(200);
        require dirname(__DIR__) . '/hotel-landing-v2.php';
        exit;
    }
    if ($isHotelDetail || $isLegacyHotelDetail) {
        $_GET['hotel'] = $isHotelDetail ? rawurldecode((string)$hotelMatch[1]) : (string)($_GET['hotel'] ?? '');
        require dirname(__DIR__) . '/hotel-detail-v1.php';
        exit;
    }
    $_GET['slug'] = $path === '/blog-details.php'
        ? (string)($_GET['slug'] ?? $_GET['post'])
        : rawurldecode((string)($blogMatch[1] ?? ''));
    http_response_code(200);
    require dirname(__DIR__) . '/published-blog-detail-v2.php';
    exit;
}

require __DIR__ . '/admin-router-v47.php';
