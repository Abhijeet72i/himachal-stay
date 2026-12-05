<?php
declare(strict_types=1);

$requestPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if ($requestPath === '/custom-himachal-itinerary/') {
    header('Location: /custom-himachal-itinerary', true, 301);
    exit;
}
if ($requestPath === '/custom-himachal-itinerary') {
    http_response_code(200);
    ob_start();
    require dirname(__DIR__) . '/custom-himachal-itinerary.php';
    $html = (string)ob_get_clean();
    $assets = '<link rel="stylesheet" href="/assets/css/itinerary-gofly-v2.css?v=20260704-02"><script src="/assets/js/itinerary-generator-v2.js?v=20260704-02"></script>';
    echo str_replace('</body>', $assets . '</body>', $html);
    exit;
}

require __DIR__ . '/admin-router-v15.php';
