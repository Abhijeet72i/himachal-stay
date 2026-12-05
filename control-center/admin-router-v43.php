<?php
declare(strict_types=1);

$uriV43 = (string)($_SERVER['REQUEST_URI'] ?? '');
$pathV43 = (string)(parse_url($uriV43, PHP_URL_PATH) ?? '/');
$isPublicV43 = PHP_SAPI !== 'cli'
    && !str_starts_with($pathV43, '/control-center/')
    && !str_starts_with($pathV43, '/api/');

if ($isPublicV43) {
    require_once dirname(__DIR__) . '/app/schema-conditional-event-v8.php';
    require_once dirname(__DIR__) . '/app/schema-generator-v7.php';
    ob_start(static fn(string $html): string => hs_schema_add_visible_event_v8($html));
    ob_start(static fn(string $html): string => hs_schema_inject_html_v7($html));

    $routesV43 = [
        '/blog.php' => 'published-blog-list-v1.php',
        '/blog/' => 'published-blog-list-v1.php',
        '/blog-details.php' => 'published-blog-detail-v1.php',
        '/web-stories.php' => 'published-web-stories-v1.php',
        '/web-stories/' => 'published-web-stories-v1.php',
    ];

    if (isset($routesV43[$pathV43])) {
        require dirname(__DIR__) . '/' . $routesV43[$pathV43];
        exit;
    }
    if (preg_match('~^/blog/([^/]+)/?$~', $pathV43, $matchV43)) {
        $_GET['slug'] = rawurldecode($matchV43[1]);
        require dirname(__DIR__) . '/published-blog-detail-v1.php';
        exit;
    }
    if (preg_match('~^/web-stories/([^/]+)/?$~', $pathV43, $matchV43)) {
        $_GET['slug'] = rawurldecode($matchV43[1]);
        require dirname(__DIR__) . '/published-web-story-detail-v2.php';
        exit;
    }
}

require __DIR__ . '/admin-router-v34.php';

