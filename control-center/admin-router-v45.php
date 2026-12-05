<?php
declare(strict_types=1);

$uriV45 = (string)($_SERVER['REQUEST_URI'] ?? '');
$pathV45 = (string)(parse_url($uriV45, PHP_URL_PATH) ?? '/');
$isPublicV45 = PHP_SAPI !== 'cli'
    && !str_starts_with($pathV45, '/control-center/')
    && !str_starts_with($pathV45, '/api/');

if ($isPublicV45) {
    require_once dirname(__DIR__) . '/app/schema-conditional-event-v8.php';
    require_once dirname(__DIR__) . '/app/schema-generator-v7.php';
    ob_start(static fn(string $html): string => hs_schema_add_visible_event_v8($html));
    ob_start(static fn(string $html): string => hs_schema_inject_html_v7($html));

    $routesV45 = [
        '/blog.php' => 'published-blog-list-v1.php',
        '/blog/' => 'published-blog-list-v1.php',
        '/blog-details.php' => 'published-blog-detail-v1.php',
        '/web-stories.php' => 'published-web-stories-v1.php',
        '/web-stories/' => 'published-web-stories-v1.php',
    ];
    if (isset($routesV45[$pathV45])) {
        http_response_code(200);
        require dirname(__DIR__) . '/' . $routesV45[$pathV45];
        exit;
    }
    if (preg_match('~^/blog/([^/]+)/?$~', $pathV45, $matchV45)) {
        http_response_code(200);
        $_GET['slug'] = rawurldecode($matchV45[1]);
        require dirname(__DIR__) . '/published-blog-detail-v1.php';
        exit;
    }
    if (preg_match('~^/web-stories/([^/]+)/?$~', $pathV45, $matchV45)) {
        http_response_code(200);
        $_GET['slug'] = rawurldecode($matchV45[1]);
        require dirname(__DIR__) . '/published-web-story-detail-v3.php';
        exit;
    }
}

require __DIR__ . '/admin-router-v34.php';

