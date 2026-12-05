<?php
declare(strict_types=1);

$requestPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if ($requestPath === '/custom-himachal-itinerary/') {
    header('Location: /custom-himachal-itinerary', true, 301);
    exit;
}
if ($requestPath === '/custom-himachal-itinerary') {
    http_response_code(200);
    require dirname(__DIR__) . '/custom-himachal-itinerary.php';
    exit;
}

require __DIR__ . '/admin-router-v14.php';
