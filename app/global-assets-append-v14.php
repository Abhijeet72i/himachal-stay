<?php
declare(strict_types=1);
$script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$uri = (string)($_SERVER['REQUEST_URI'] ?? '');
if (PHP_SAPI === 'cli' || str_contains($script, '/api/lead.php')) return;
if (str_contains($script, '/api/') || str_contains($script, '/app/') || str_contains($script, '/control-center/notifications.php') || str_contains($script, '/control-center/admin-summary.php') || str_contains($script, '/control-center/profile-photo-upload') || str_contains($script, '/control-center/receipt-share-link.php') || str_contains($script, '/control-center/payment-submissions.php') || str_contains($uri, '/api/')) return;
if (str_contains($script, '/control-center/') || str_contains($uri, '/control-center/')) {
    $isReceipt = (str_contains($script, '/orders.php') || str_contains($script, '/rental-orders.php') || str_contains($script, '/transaction-receipt.php')) && (isset($_GET['view']) || isset($_GET['id'])); ?>
<link rel="stylesheet" href="/assets/css/admin-enhancements.css?v=20260704-03">
<link rel="stylesheet" href="/assets/css/admin-dark-complete.css?v=20260704-02">
<link rel="stylesheet" href="/assets/css/admin-clean-ui.css?v=20260704-02">
<link rel="stylesheet" href="/assets/css/admin-night-link-fix.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/dashboard-card-links.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/profile-upload-chart-fix.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/admin-dark-dashboard-fix.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/rental-pricing.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/account-security.css?v=20260704-01">
<script src="/assets/js/admin-enhancements.js?v=20260704-03"></script>
<script src="/assets/js/admin-shell-v2.js?v=20260704-02"></script>
<script src="/assets/js/dashboard-card-links.js?v=20260704-01"></script>
<script src="/assets/js/earnings-zero-chart-v2.js?v=20260704-02"></script>
<script src="/assets/js/profile-photo-upload-v2.js?v=20260704-02"></script>
<script src="/assets/js/admin-rental-pricing.js?v=20260704-01"></script>
<script src="/assets/js/account-receipt-workflow.js?v=20260704-01"></script>
<?php if ($isReceipt): ?><link rel="stylesheet" href="/assets/css/advance-payment-options.css?v=20260704-02"><script src="/assets/js/advance-payment-options.js?v=20260704-02"></script><?php endif; return;
} ?>
<link rel="stylesheet" href="/assets/css/search-booking-integration.css?v=20260703-01">
<link rel="stylesheet" href="/assets/css/universal-lead-forms.css?v=20260704-01">
<link rel="stylesheet" href="/assets/css/rental-pricing.css?v=20260704-01">
<script src="/assets/js/search-booking-integration.js?v=20260703-01"></script>
<script src="/assets/js/universal-lead-forms.js?v=20260704-01"></script>
<script src="/assets/js/public-rental-pricing.js?v=20260704-01"></script>
<script src="/assets/js/custom-itinerary-nav.js?v=20260704-01"></script>
