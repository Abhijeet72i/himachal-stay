<?php
declare(strict_types=1);
$script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
if ($script === 'C:/xampp/htdocs/api/lead.php') {
    register_shutdown_function(static function (): void {
        if (http_response_code() !== 201) return;
        require_once __DIR__ . '/../app/bootstrap.php';
        require_once __DIR__ . '/../app/lead-email-workflow.php';
        hs_process_recent_lead_email();
    });
    return;
}
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('hs_admin_session');
    session_start();
}
$emitAdminAssets = static function (bool $receipt = false): void {
    $hsReceiptAssets = $receipt;
    require __DIR__ . '/../app/admin-assets-output-v6.php';
};
$kind = null;
$transactionId = 0;
if ($script === 'C:/xampp/htdocs/control-center/orders.php' && (!empty($_GET['view']) || !empty($_GET['id']))) {
    $kind = 'booking';
    $transactionId = (int)($_GET['view'] ?? $_GET['id']);
}
if ($script === 'C:/xampp/htdocs/control-center/rental-orders.php' && (!empty($_GET['view']) || !empty($_GET['id']))) {
    $kind = 'rental';
    $transactionId = (int)($_GET['view'] ?? $_GET['id']);
}
if ($kind !== null) {
    $_GET['kind'] = $kind;
    $_GET['id'] = $transactionId;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'send_email') {
        require_once __DIR__ . '/../app/bootstrap.php';
        require_once __DIR__ . '/../app/transaction-email-v2.php';
        hs_require_admin();
        hs_check_csrf();
        try {
            hs_email_transaction($kind, $transactionId, trim((string)($_POST['recipient'] ?? '')));
            $_SESSION['hs_receipt_flash'] = 'Confirmation and receipt emailed successfully through Hostinger SMTP.';
        } catch (Throwable $exception) {
            $_SESSION['hs_receipt_error'] = $exception->getMessage();
        }
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
    require __DIR__ . '/transaction-receipt.php';
    $emitAdminAssets(true);
    exit;
}
if ($script !== 'C:/xampp/htdocs/control-center/index.php' || empty($_SESSION['hs_admin_id'])) return;
$page = (string)($_GET['page'] ?? 'dashboard');
if ($page === '' || $page === 'dashboard') {
    require __DIR__ . '/unified-dashboard.php';
    $emitAdminAssets();
    exit;
}
if ($page === 'bookings') {
    require __DIR__ . '/orders.php';
    $emitAdminAssets();
    exit;
}
if ($page === 'rentals') {
    require __DIR__ . '/rental-orders.php';
    $emitAdminAssets();
    exit;
}
