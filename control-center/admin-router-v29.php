<?php
declare(strict_types=1);

$requestPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if (in_array($requestPath, ['/glossary','/glossary/','/glossary.php'], true)) {
    http_response_code(200);
    ob_start();
    require dirname(__DIR__) . '/glossary.php';
    $html = (string)ob_get_clean();
    $html = str_replace(
        '<head>',
        '<head><base href="/"><link rel="canonical" href="/glossary/">',
        $html
    );
    $assets = '<link rel="stylesheet" href="/assets/css/glossary-gofly-v2.css?v=20260704-02">' .
        '<script src="/assets/js/glossary-gofly-v2.js?v=20260704-02"></script>';
    echo str_replace('</body>', $assets . '</body>', $html);
    require dirname(__DIR__) . '/app/global-assets-append-v16.php';
    exit;
}

require __DIR__ . '/admin-router-v27.php';
