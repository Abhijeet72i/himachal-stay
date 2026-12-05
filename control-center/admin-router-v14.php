<?php
declare(strict_types=1);

$script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_FILENAME'] ?? ''));
$isBookingReceipt = $script === 'C:/xampp/htdocs/control-center/orders.php' && (!empty($_GET['view']) || !empty($_GET['id']));
$isRentalReceipt = $script === 'C:/xampp/htdocs/control-center/rental-orders.php' && (!empty($_GET['view']) || !empty($_GET['id']));

if (($isBookingReceipt || $isRentalReceipt) && isset($_GET['download'])) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('hs_admin_session');
        session_start();
    }
    require_once __DIR__ . '/../app/bootstrap.php';
    require_once __DIR__ . '/../app/payment-workflow.php';
    hs_require_admin();
    $kind = $isRentalReceipt ? 'rental' : 'booking';
    $id = (int)($_GET['view'] ?? $_GET['id']);
    $transaction = hs_payment_transaction($kind, $id);
    if (!$transaction) {
        http_response_code(404);
        exit('Transaction not found.');
    }
    header('Location: ' . hs_public_receipt_url($kind, $transaction, true));
    exit;
}

require __DIR__ . '/admin-router-v13.php';
