<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';
require_once __DIR__ . '/app/payment-workflow.php';
require_once __DIR__ . '/app/smtp-mailer.php';

$kind = ($_GET['kind'] ?? $_POST['kind'] ?? '') === 'rental' ? 'rental' : 'booking';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$signature = (string)($_GET['sig'] ?? $_POST['sig'] ?? '');
$transaction = $id > 0 ? hs_payment_transaction($kind, $id) : null;
if (!$transaction || !hs_valid_transaction_signature($kind, $id, (string)$transaction['reference'], $signature)) {
    http_response_code(404);
    exit('Payment link is invalid.');
}

$total = (float)($transaction['amount'] ?? 0);
$received = (float)($transaction['advance_amount'] ?? 0);
$balance = max(0, $total - $received);
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    try {
        $amount = round((float)($_POST['amount'] ?? 0), 2);
        $reference = strtoupper(trim((string)($_POST['payment_reference'] ?? '')));
        $method = trim((string)($_POST['payment_method'] ?? ''));
        $type = in_array($_POST['payment_type'] ?? '', ['advance','full','other'], true) ? $_POST['payment_type'] : 'advance';
        if ($amount <= 0 || ($balance > 0 && $amount > $balance + .01)) {
            throw new RuntimeException('Enter a valid payment amount up to the current balance.');
        }
        if ($reference === '' || strlen($reference) < 4) {
            throw new RuntimeException('Enter the UTR or payment reference.');
        }
        if ($method === '') {
            throw new RuntimeException('Select the payment method.');
        }

        $pdo = hs_db();
        $pdo->beginTransaction();
        $insert = $pdo->prepare(
            "INSERT INTO payment_submissions
             (transaction_kind,transaction_id,customer_email,customer_phone,amount,payment_type,payment_method,payment_reference)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $insert->execute([$kind,$id,$transaction['email'],$transaction['phone'],$amount,$type,$method,$reference]);
        $table = $kind === 'rental' ? 'rentals' : 'bookings';
        $pdo->prepare("UPDATE $table SET payment_status='receipt_submitted',payment_method=?,payment_reference=? WHERE id=?")
            ->execute([$method,$reference,$id]);
        $pdo->commit();
        $success = true;

        $subject = 'Payment details received ' . $transaction['reference'] . ' | Himachal Stay';
        $html = '<div style="font-family:Arial;max-width:650px;margin:auto"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" width="190" alt="Himachal Stay"><h2>Payment details received</h2><p>Dear ' . hs_e($transaction['customer_name']) . ',</p><p>We received your payment submission of <strong>₹' . number_format($amount, 2) . '</strong> with reference <strong>' . hs_e($reference) . '</strong>.</p><p>Its status is <strong>Receipt Submitted</strong>. We will verify it and email the updated confirmation and receipt.</p><p>For help, call or WhatsApp +91 9816075319.</p></div>';
        if (filter_var($transaction['email'], FILTER_VALIDATE_EMAIL)) {
            try { hs_smtp_send($transaction['email'], $subject, $html, hs_setting('email_from', 'info@himachalstay.in')); } catch (Throwable) {}
        }
        $adminHtml = '<div style="font-family:Arial"><h2>Payment verification required</h2><p>' . hs_e($transaction['customer_name']) . ' submitted ₹' . number_format($amount, 2) . ' for ' . hs_e($transaction['reference']) . '.</p><p>Method: ' . hs_e($method) . '<br>Reference: ' . hs_e($reference) . '</p><p>Open the admin receipt to verify the payment.</p></div>';
        foreach (preg_split('/[\s,;]+/', hs_setting('notification_emails')) as $adminEmail) {
            if (filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                try { hs_smtp_send($adminEmail, 'Verify payment ' . $transaction['reference'], $adminHtml, hs_setting('email_from', 'info@himachalstay.in')); } catch (Throwable) {}
            }
        }
    } catch (Throwable $exception) {
        if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
        $error = $exception->getCode() === '23000' ? 'This payment reference was already submitted.' : $exception->getMessage();
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Confirm Payment | Himachal Stay</title>
<style>*{box-sizing:border-box}body{margin:0;background:#eff4f0;color:#1e3026;font:14px/1.5 Arial,sans-serif}.card{max-width:610px;margin:35px auto;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 15px 45px #173f2b18}.head{padding:24px 28px;background:#173f2b;color:#fff}.head img{width:190px;max-height:70px;object-fit:contain;object-position:left}.body{padding:28px}.summary{display:grid;gap:7px;padding:16px;background:#eef6f0;border-radius:12px;margin:18px 0}.summary div{display:flex;justify-content:space-between}.body label{display:grid;gap:6px;margin:14px 0;font-weight:700}.body input,.body select{width:100%;padding:12px;border:1px solid #ccd9cf;border-radius:9px}.body button,.pay{display:inline-block;padding:12px 17px;border:0;border-radius:9px;background:#1d6b48;color:#fff;text-decoration:none;font-weight:800;cursor:pointer}.pay{background:#ddef72;color:#173b28;margin-right:8px}.alert{padding:13px;border-radius:9px}.error{background:#ffe4e4;color:#8b2828}.success{background:#e4f5e9;color:#1e6a3d}@media(max-width:650px){.card{margin:0;border-radius:0;min-height:100vh}}</style></head><body><main class="card"><header class="head"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay"><h1>Payment confirmation</h1><p><?=hs_e($transaction['reference'])?> · <?=hs_e($transaction['customer_name'])?></p></header><section class="body">
<?php if($success):?><div class="alert success"><strong>Payment details submitted.</strong><br>We will verify the payment and email the updated receipt.</div><p><a href="<?=hs_e(hs_public_receipt_url($kind,$transaction))?>">View booking receipt</a></p>
<?php else:?><div class="summary"><div><span>Total amount</span><strong>₹<?=number_format($total,2)?></strong></div><div><span>Already received</span><strong>₹<?=number_format($received,2)?></strong></div><div><span>Balance</span><strong>₹<?=number_format($balance,2)?></strong></div></div>
<?php if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?><p><a class="pay" href="<?=hs_e(hs_payment_link())?>" target="_blank" rel="noopener">Open payment link</a></p>
<form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="kind" value="<?=hs_e($kind)?>"><input type="hidden" name="id" value="<?=$id?>"><input type="hidden" name="sig" value="<?=hs_e($signature)?>">
<label>Amount paid ₹<input type="number" name="amount" min="1" max="<?=hs_e((string)$balance)?>" step=".01" value="<?=hs_e((string)$balance)?>" required></label>
<label>Payment type<select name="payment_type"><option value="advance">Advance payment</option><option value="full">Full payment</option><option value="other">Other payment</option></select></label>
<label>Payment method<select name="payment_method" required><option value="">Select method</option><option>UPI</option><option>Google Pay</option><option>PhonePe</option><option>Bank Transfer</option><option>Cash</option></select></label>
<label>UTR / payment reference<input name="payment_reference" minlength="4" required></label><button>Submit payment details</button></form><?php endif;?>
</section></main></body></html>
