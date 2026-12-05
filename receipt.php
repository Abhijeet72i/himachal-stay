<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/payment-workflow.php';

$kind = ($_GET['kind'] ?? '') === 'rental' ? 'rental' : 'booking';
$id = (int)($_GET['id'] ?? 0);
$transaction = $id > 0 ? hs_payment_transaction($kind, $id) : null;
if (!$transaction || !hs_valid_transaction_signature($kind, $id, (string)$transaction['reference'], (string)($_GET['sig'] ?? ''))) {
    http_response_code(404);
    exit('Receipt not found or link expired.');
}

$total = (float)($transaction['amount'] ?? 0);
$advance = (float)($transaction['advance_amount'] ?? 0);
$balance = max(0, $total - $advance);
$days = $kind === 'rental' ? hs_rental_days($transaction) : 0;
$avatar = '/api/customer-avatar.php?email=' . rawurlencode((string)($transaction['email'] ?? ''));
$paymentUrl = hs_payment_confirmation_url($kind, $transaction);
$downloadUrl = hs_public_receipt_url($kind, $transaction, true);

if (isset($_GET['download'])) {
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: attachment; filename="Himachal-Stay-' . preg_replace('/[^A-Za-z0-9-]/', '-', (string)$transaction['reference']) . '.html"');
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= hs_e($transaction['reference']) ?> | Himachal Stay Receipt</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#eef3ef;color:#1d3025;font:14px/1.5 Arial,sans-serif}.actions{display:flex;gap:10px;justify-content:center;padding:18px;position:sticky;top:0;background:#eef3ef}.actions a,.actions button{border:0;border-radius:9px;padding:11px 15px;background:#1d6b48;color:#fff;text-decoration:none;font-weight:700;cursor:pointer}.actions .pay{background:#d9ef68;color:#183b29}.receipt{max-width:820px;margin:0 auto 35px;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 15px 45px #183c2515}.brand{display:flex;align-items:center;justify-content:space-between;padding:25px 30px;background:#173f2b;color:#fff}.brand img{width:190px;max-height:72px;object-fit:contain;object-position:left center}.brand div{text-align:right}.brand small{display:block;color:#bed0c4}.status{display:flex;gap:8px;padding:20px 30px 0}.status span{padding:7px 11px;border-radius:999px;background:#e9f2eb;font-weight:700}.content{padding:25px 30px}.title{padding-bottom:20px;border-bottom:1px solid #e1e9e3}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:20px 0}.box{padding:17px;background:#f5f8f6;border:1px solid #dfe8e1;border-radius:12px}.customer{display:flex;align-items:center;gap:13px}.customer img{width:58px;height:58px;border-radius:50%;object-fit:cover;border:3px solid #d9ef68}.box small{display:block;color:#68786e}.box strong{font-size:16px}.box p{margin:6px 0 0}table{width:100%;border-collapse:collapse;margin:20px 0}th,td{padding:12px;border-bottom:1px solid #dfe7e1;text-align:left}th:last-child,td:last-child{text-align:right}.total td{background:#e8f2ea;font-size:17px;font-weight:800}.note{padding:16px;background:#f5f8f6;border-radius:11px;margin-top:16px}.footer{padding:22px 30px;border-top:1px solid #e0e7e2;text-align:center}@media(max-width:620px){.actions{flex-wrap:wrap}.brand{align-items:flex-start;gap:15px;flex-direction:column}.brand div{text-align:left}.grid{grid-template-columns:1fr}.content{padding:20px}.status{padding-left:20px}}@media print{body{background:#fff}.actions{display:none}.receipt{box-shadow:none;margin:0;max-width:none;border-radius:0}}
</style>
</head>
<body>
<?php if (!isset($_GET['download'])): ?>
<nav class="actions">
    <button onclick="window.print()">Print receipt</button>
    <a href="<?= hs_e($downloadUrl) ?>">Download receipt</a>
    <?php if ($balance > 0): ?><a class="pay" href="<?= hs_e(hs_payment_link()) ?>" target="_blank" rel="noopener">Pay now</a><a href="<?= hs_e($paymentUrl) ?>">I have paid</a><?php endif; ?>
</nav>
<?php endif; ?>
<article class="receipt">
    <header class="brand">
        <img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay">
        <div><small>Receipt / booking reference</small><strong><?= hs_e($transaction['reference']) ?></strong></div>
    </header>
    <div class="status"><span><?= hs_e(hs_status_label((string)$transaction['status'])) ?></span><span><?= hs_e(hs_status_label((string)$transaction['payment_status'])) ?></span></div>
    <main class="content">
        <section class="title"><h1><?= hs_e($transaction['order_title'] ?: $transaction['booking_type']) ?></h1><p><?= hs_e((string)($transaction['destination'] ?? '')) ?><?= !empty($transaction['start_date']) ? ' · ' . hs_e(date('d M Y', strtotime($transaction['start_date']))) : '' ?><?= !empty($transaction['end_date']) ? ' to ' . hs_e(date('d M Y', strtotime($transaction['end_date']))) : '' ?></p></section>
        <div class="grid">
            <section class="box customer"><img src="<?= hs_e($avatar) ?>" alt=""><div><small>Customer</small><strong><?= hs_e($transaction['customer_name']) ?></strong><p><?= hs_e($transaction['phone']) ?><br><?= hs_e((string)$transaction['email']) ?></p></div></section>
            <section class="box"><small>Service</small><strong><?= hs_e($transaction['booking_type']) ?></strong><p><?= $kind === 'rental' ? 'Quantity: ' . (int)($transaction['quantity'] ?? 1) . ($days ? ' · ' . $days . ' day' . ($days === 1 ? '' : 's') : '') : 'Guests: ' . (int)($transaction['guests'] ?? 1) ?></p></section>
        </div>
        <table><thead><tr><th>Description</th><th>Amount</th></tr></thead><tbody>
            <tr><td><?= hs_e($transaction['order_title'] ?: $transaction['booking_type']) ?><?= $kind === 'rental' && !empty($transaction['daily_rate']) ? ' · ₹' . number_format((float)$transaction['daily_rate'], 2) . '/day' : '' ?></td><td>₹<?= number_format($total, 2) ?></td></tr>
            <tr><td>Advance received</td><td>- ₹<?= number_format($advance, 2) ?></td></tr>
            <tr class="total"><td>Balance due</td><td>₹<?= number_format($balance, 2) ?></td></tr>
        </tbody></table>
        <section class="note"><strong>Payment details</strong><p>Status: <?= hs_e(hs_status_label((string)$transaction['payment_status'])) ?><br>Method: <?= hs_e(trim((string)($transaction['payment_method'] ?? '')) ?: 'To be confirmed') ?><?= !empty($transaction['payment_reference']) ? '<br>Reference: ' . hs_e($transaction['payment_reference']) : '' ?></p></section>
        <?php if (!empty($transaction['customer_note'])): ?><section class="note"><strong>Booking details</strong><p><?= nl2br(hs_e($transaction['customer_note'])) ?></p></section><?php endif; ?>
    </main>
    <footer class="footer"><strong>Thank you for choosing Himachal Stay.</strong><p>For help, call or WhatsApp +91 9816075319.</p></footer>
</article>
</body>
</html>
