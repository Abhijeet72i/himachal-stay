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

if ($script === 'C:/xampp/htdocs/control-center/index.php' && ($_GET['action'] ?? '') === 'logout') {
    require __DIR__ . '/logout.php';
    exit;
}

if ($script === 'C:/xampp/htdocs/control-center/index.php' && empty($_SESSION['hs_admin_id'])) {
    require __DIR__ . '/admin-login-v2.php';
    exit;
}

$emitAdminAssets = static function (bool $receipt = false): void {
    $hsReceiptAssets = $receipt;
    require __DIR__ . '/../app/admin-assets-output-v7.php';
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
        require_once __DIR__ . '/../app/transaction-email-v3.php';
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

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_payment') {
        require_once __DIR__ . '/../app/bootstrap.php';
        require_once __DIR__ . '/../app/payment-workflow.php';
        require_once __DIR__ . '/../app/transaction-email-v3.php';
        $before = hs_payment_transaction($kind, $transactionId);
        $adminId = (int)($_SESSION['hs_admin_id'] ?? 0);
        register_shutdown_function(static function () use ($kind, $transactionId, $before, $adminId): void {
            try {
                $after = hs_payment_transaction($kind, $transactionId);
                if (!$after || !$before) return;
                $changed = $after['payment_status'] !== $before['payment_status']
                    || (float)($after['advance_amount'] ?? 0) !== (float)($before['advance_amount'] ?? 0)
                    || (string)($after['payment_reference'] ?? '') !== (string)($before['payment_reference'] ?? '');
                $verified = in_array($after['payment_status'], ['deposit_paid','partial','online_paid','paid'], true);
                if (!$changed || !$verified) return;
                if (!empty($after['payment_reference'])) {
                    hs_db()->prepare("UPDATE payment_submissions SET status='verified',verified_by=?,verified_at=NOW() WHERE transaction_kind=? AND transaction_id=? AND payment_reference=?")
                        ->execute([$adminId,$kind,$transactionId,$after['payment_reference']]);
                }
                if (filter_var($after['email'], FILTER_VALIDATE_EMAIL)) {
                    hs_email_transaction($kind, $transactionId, $after['email']);
                }
            } catch (Throwable $exception) {
                error_log('Automatic payment confirmation failed: ' . $exception->getMessage());
            }
        });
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
