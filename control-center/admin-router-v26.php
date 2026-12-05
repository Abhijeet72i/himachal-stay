<?php
declare(strict_types=1);

$requestPath = parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if ($requestPath === '/api/email-itinerary.php') {
    require dirname(__DIR__) . '/api/email-itinerary-v2.php';
    exit;
}
if ($requestPath === '/control-center/transaction-receipt.php') {
    require_once dirname(__DIR__) . '/app/bootstrap.php';
    require_once dirname(__DIR__) . '/app/booking-amount-repair-v2.php';
    hs_require_admin();
    if (($_GET['kind'] ?? 'booking') !== 'rental' && (int)($_GET['id'] ?? 0) > 0) {
        hs_repair_booking_amount(hs_db(), (int)$_GET['id']);
    }
    require __DIR__ . '/transaction-receipt.php';
    exit;
}
if ($requestPath === '/custom-himachal-itinerary/') {
    header('Location: /custom-himachal-itinerary', true, 301);
    exit;
}
if ($requestPath === '/custom-himachal-itinerary') {
    http_response_code(200);
    ob_start();
    require dirname(__DIR__) . '/custom-himachal-itinerary.php';
    $html = (string)ob_get_clean();
    $assets = '<link rel="stylesheet" href="/assets/css/itinerary-gofly-v2.css?v=20260704-03">' .
        '<link rel="stylesheet" href="/assets/css/itinerary-advanced-v4.css?v=20260704-02">' .
        '<link rel="stylesheet" href="/assets/css/itinerary-modal-fix-v7.css?v=20260704-02">' .
        '<link rel="stylesheet" href="/assets/css/itinerary-complete-v10.css?v=20260704-01">' .
        '<script>window.__hsNativeAddEventListener=document.addEventListener;document.addEventListener=function(){window.__hsNativeAddEventListener.apply(document,arguments);return function(){};};</script>' .
        '<script src="/assets/js/itinerary-generator-v2.js?v=20260704-03"></script>' .
        '<script>document.addEventListener=window.__hsNativeAddEventListener;delete window.__hsNativeAddEventListener;</script>' .
        '<script src="/assets/js/itinerary-pricing-v3.js?v=20260704-01"></script>' .
        '<script src="/assets/js/itinerary-advanced-v4.js?v=20260704-02"></script>' .
        '<script src="/assets/js/itinerary-fixes-v5.js?v=20260704-01"></script>' .
        '<script src="/assets/js/itinerary-polish-v6.js?v=20260704-01"></script>' .
        '<script src="/assets/js/itinerary-rates-v7.js?v=20260704-02"></script>' .
        '<script src="/assets/js/itinerary-rate-labels-v8.js?v=20260704-01"></script>' .
        '<script src="/assets/js/itinerary-innova-rate-v9.js?v=20260704-01"></script>' .
        '<script src="/assets/js/itinerary-complete-v10.js?v=20260704-01"></script>' .
        '<script src="/assets/js/itinerary-destination-pricing-v11.js?v=20260704-01"></script>';
    echo str_replace('</body>', $assets . '</body>', $html);
    exit;
}

require __DIR__ . '/admin-router-v15.php';
