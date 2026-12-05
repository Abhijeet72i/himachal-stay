<?php
declare(strict_types=1);

$pathV35 = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptV35 = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
$isAdminV35 = str_starts_with($pathV35, '/control-center') || str_contains($scriptV35, '/control-center/');

if (PHP_SAPI === 'cli' || str_starts_with($pathV35, '/api/') || str_starts_with($pathV35, '/database/')) {
    return;
}

if ($isAdminV35) {
    require __DIR__ . '/admin-assets-output-v7.php';
    ?>
<script src="/assets/js/admin-notification-read-fix-v2.js?v=20260704-01"></script>
<?php
    return;
}

require __DIR__ . '/global-assets-append-v32.php';
?>
<link rel=stylesheet href=/assets/css/homepage-booking-calendar-fix-v1.css?v=20260713-01>
<script src=/assets/js/homepage-booking-calendar-fix-v1.js?v=20260713-01></script>
<link rel=stylesheet href=/assets/css/public-chatbot-v1.css?v=20260713-04>
<script src=/assets/js/public-chatbot-v1.js?v=20260713-06></script>
<?php

