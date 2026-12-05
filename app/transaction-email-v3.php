<?php
declare(strict_types=1);

require_once __DIR__ . '/smtp-mailer.php';
require_once __DIR__ . '/payment-workflow.php';

function hs_email_transaction(string $kind, int $id, string $recipient): void
{
    $transaction = hs_payment_transaction($kind, $id);
    if (!$transaction) throw new RuntimeException('Transaction not found.');
    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('A valid customer email is required.');

    $isRental = $kind === 'rental';
    $days = $isRental ? hs_rental_days($transaction) : 0;
    $quantity = max(1, (int)($transaction['quantity'] ?? 1));
    $rate = (float)($transaction['daily_rate'] ?? 0);
    $calculated = $isRental && $days && $rate ? $days * $quantity * $rate : 0;
    $total = (float)($transaction['amount'] ?? 0);
    if ($total <= 0 && $calculated > 0) $total = $calculated;
    $advance = (float)($transaction['advance_amount'] ?? 0);
    $balance = max(0, $total - $advance);
    $paymentStatus = hs_status_label((string)$transaction['payment_status']);
    $orderStatus = hs_status_label((string)$transaction['status']);
    $paymentMethod = trim((string)($transaction['payment_method'] ?? '')) ?: 'To be confirmed';
    $logo = 'https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png';
    $avatar = 'https://www.gravatar.com/avatar/' . md5(strtolower(trim((string)$transaction['email'])) . '') . '?s=96&d=identicon&r=g';
    $receiptUrl = hs_public_receipt_url($kind, $transaction);
    $confirmUrl = hs_payment_confirmation_url($kind, $transaction);
    $payUrl = hs_payment_link();
    $dateLabel = 'To be confirmed';
    if (!empty($transaction['start_date'])) {
        $dateLabel = date('d M Y', strtotime($transaction['start_date']));
        if (!empty($transaction['end_date'])) $dateLabel .= ' – ' . date('d M Y', strtotime($transaction['end_date']));
    }

    $rentalRows = '';
    if ($isRental) {
        $rentalRows = email_row('Rental days', (string)$days) .
            email_row('Daily price', '₹' . number_format($rate, 2) . ' / day') .
            email_row('Quantity', (string)$quantity);
    }

    $paymentButtons = '';
    if ($balance > 0) {
        $paymentButtons = '<div style="margin:22px 0;padding:18px;background:#f3f8f4;border:1px solid #d5e5d9;border-radius:12px">' .
            '<strong style="display:block;margin-bottom:10px">Payment options</strong>' .
            '<span>25% advance: <strong>₹' . number_format($total * .25, 2) . '</strong></span><br>' .
            '<span>30% advance: <strong>₹' . number_format($total * .30, 2) . '</strong></span><br>' .
            '<span>Full balance: <strong>₹' . number_format($balance, 2) . '</strong></span><br>' .
            '<a href="' . hs_e($payUrl) . '" style="display:inline-block;margin:14px 8px 0 0;padding:12px 17px;background:#dcef6d;color:#173b28;text-decoration:none;border-radius:8px;font-weight:bold">Pay now</a>' .
            '<a href="' . hs_e($confirmUrl) . '" style="display:inline-block;margin-top:14px;padding:12px 17px;background:#1d6b48;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold">I have paid</a>' .
            '</div>';
    }

    $details = trim((string)($transaction['customer_note'] ?? ''));
    if ($isRental && $details === '') {
        $details = $transaction['order_title'] . ' for ' . $days . ' day' . ($days === 1 ? '' : 's') . '.';
    }
    $subjectPrefix = in_array($transaction['payment_status'], ['partial','deposit_paid','paid','online_paid'], true)
        ? 'Payment confirmation'
        : 'Booking confirmation';

    $html = '<!doctype html><html><body style="margin:0;background:#f1f5f2;font-family:Arial,sans-serif;color:#203027">' .
        '<div style="max-width:720px;margin:25px auto;background:#fff;border-radius:16px;overflow:hidden">' .
        '<div style="padding:22px 28px;background:#173f2b;color:#fff"><img src="' . hs_e($logo) . '" width="190" alt="Himachal Stay" style="display:block;max-height:72px;object-fit:contain;margin-bottom:12px"><h1 style="margin:0;font-size:23px">' . $subjectPrefix . ' &amp; receipt</h1></div>' .
        '<div style="padding:28px"><div style="display:flex;align-items:center;gap:12px"><img src="' . hs_e($avatar) . '" width="58" height="58" alt="" style="border-radius:50%;border:3px solid #dcef6d"><div><p style="margin:0">Dear <strong>' . hs_e($transaction['customer_name']) . '</strong>,</p><p style="margin:5px 0 0">Your latest booking and payment details are below.</p></div></div>' .
        '<div style="margin:20px 0"><span style="display:inline-block;padding:7px 10px;background:#e8f2ea;border-radius:20px;margin-right:6px"><strong>Order:</strong> ' . hs_e($orderStatus) . '</span><span style="display:inline-block;padding:7px 10px;background:#e8f2ea;border-radius:20px"><strong>Payment:</strong> ' . hs_e($paymentStatus) . '</span></div>' .
        '<table style="width:100%;border-collapse:collapse">' .
        email_row('Reference', (string)$transaction['reference'], true) .
        email_row('Booking', (string)($transaction['order_title'] ?: $transaction['booking_type'])) .
        email_row('Travel / rental dates', $dateLabel) .
        $rentalRows .
        email_row('Total amount', '₹' . number_format($total, 2), true) .
        email_row('Advance received', '₹' . number_format($advance, 2)) .
        '<tr><td style="padding:12px;background:#e8f2ea"><strong>Balance due</strong></td><td style="padding:12px;background:#e8f2ea;text-align:right"><strong>₹' . number_format($balance, 2) . '</strong></td></tr></table>' .
        '<p><strong>Payment status:</strong> ' . hs_e($paymentStatus) . '<br><strong>Payment method:</strong> ' . hs_e($paymentMethod) . (!empty($transaction['payment_reference']) ? '<br><strong>Payment reference:</strong> ' . hs_e($transaction['payment_reference']) : '') . '</p>' .
        $paymentButtons .
        ($details !== '' ? '<div style="margin-top:18px;padding:15px;background:#f4f7f4;border-radius:10px"><strong>Booking details</strong><p style="line-height:1.6">' . nl2br(hs_e($details)) . '</p></div>' : '') .
        '<p><a href="' . hs_e($receiptUrl) . '" style="display:inline-block;margin-top:15px;padding:11px 16px;background:#173f2b;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold">View, print or download receipt</a></p>' .
        '<p style="margin-top:25px">For help, call or WhatsApp <strong>+91 9816075319</strong>.</p><p>Thank you for choosing Himachal Stay.</p></div></div></body></html>';

    $subject = $subjectPrefix . ' ' . $transaction['reference'] . ' | Himachal Stay';
    try {
        hs_smtp_send($recipient, $subject, $html, hs_setting('email_from', 'info@himachalstay.in'));
        hs_db()->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status) VALUES (?,?,'email',?,'sent')")
            ->execute([$kind,$id,$recipient]);
        $table = $kind === 'rental' ? 'rentals' : 'bookings';
        hs_db()->prepare("UPDATE $table SET confirmation_sent_at=NOW(),receipt_sent_at=NOW() WHERE id=?")->execute([$id]);
    } catch (Throwable $exception) {
        hs_db()->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status,error_message) VALUES (?,?,'email',?,'failed',?)")
            ->execute([$kind,$id,$recipient,mb_substr($exception->getMessage(),0,2000)]);
        throw $exception;
    }
}

function email_row(string $label, string $value, bool $strong = false): string
{
    $safeValue = hs_e($value);
    if ($strong) $safeValue = '<strong>' . $safeValue . '</strong>';
    return '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">' . hs_e($label) . '</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">' . $safeValue . '</td></tr>';
}
