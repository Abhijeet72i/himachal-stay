<?php
declare(strict_types=1);

$uriV46 = (string)($_SERVER['REQUEST_URI'] ?? '');
$pathV46 = (string)(parse_url($uriV46, PHP_URL_PATH) ?? '/');
$isPublicV46 = PHP_SAPI !== 'cli'
    && !str_starts_with($pathV46, '/control-center/')
    && !str_starts_with($pathV46, '/api/');

if ($isPublicV46) {
    require_once dirname(__DIR__) . '/app/schema-conditional-event-v8.php';
    require_once dirname(__DIR__) . '/app/schema-generator-v8.php';
    ob_start(static fn(string $html): string => hs_schema_add_visible_event_v8($html));
    ob_start(static fn(string $html): string => hs_schema_inject_html_v8($html));

    $routesV46 = [
        '/blog.php' => 'published-blog-list-v1.php',
        '/blog/' => 'published-blog-list-v1.php',
        '/blog-details.php' => 'published-blog-detail-v1.php',
        '/web-stories.php' => 'published-web-stories-v1.php',
        '/web-stories/' => 'published-web-stories-v1.php',
    ];
    if (isset($routesV46[$pathV46])) {
        http_response_code(200);
        require dirname(__DIR__) . '/' . $routesV46[$pathV46];
        exit;
    }
    if (preg_match('~^/blog/([^/]+)/?$~', $pathV46, $matchV46)) {
        http_response_code(200);
        $_GET['slug'] = rawurldecode($matchV46[1]);
        require dirname(__DIR__) . '/published-blog-detail-v1.php';
        exit;
    }
    if (preg_match('~^/web-stories/([^/]+)/?$~', $pathV46, $matchV46)) {
        http_response_code(200);
        $_GET['slug'] = rawurldecode($matchV46[1]);
        require dirname(__DIR__) . '/published-web-story-detail-v3.php';
        exit;
    }
}

require __DIR__ . '/admin-router-v34.php';

