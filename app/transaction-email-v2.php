<?php
declare(strict_types=1);

require_once __DIR__ . '/smtp-mailer.php';

function hs_email_transaction(string $kind, int $id, string $recipient): void
{
    $pdo = hs_db();
    if ($kind === 'rental') {
        $stmt = $pdo->prepare(
            "SELECT r.*, i.name AS order_title, i.price_per_day AS daily_rate,
                    'Rental accessories' AS booking_type
             FROM rentals r
             JOIN rental_items i ON i.id = r.item_id
             WHERE r.id = ? AND r.deleted_at IS NULL"
        );
    } else {
        $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = ? AND deleted_at IS NULL');
    }
    $stmt->execute([$id]);
    $transaction = $stmt->fetch();
    if (!$transaction) {
        throw new RuntimeException('Transaction not found.');
    }

    $isRental = $kind === 'rental';
    $days = 0;
    if (!empty($transaction['start_date']) && !empty($transaction['end_date'])) {
        $start = new DateTimeImmutable($transaction['start_date']);
        $end = new DateTimeImmutable($transaction['end_date']);
        $days = max(1, (int)$start->diff($end)->format('%a'));
    } elseif (!empty($transaction['start_date'])) {
        $days = 1;
    }

    $quantity = max(1, (int)($transaction['quantity'] ?? 1));
    $dailyRate = (float)($transaction['daily_rate'] ?? 0);
    $calculatedRentalTotal = $isRental && $days > 0 && $dailyRate > 0
        ? $days * $dailyRate * $quantity
        : 0;
    $storedTotal = $transaction['amount'] !== null ? (float)$transaction['amount'] : 0;
    $total = $storedTotal > 0 ? $storedTotal : $calculatedRentalTotal;
    $advance = $transaction['advance_amount'] !== null ? (float)$transaction['advance_amount'] : 0;
    $balance = max(0, $total - $advance);

    $title = hs_e($transaction['order_title'] ?: $transaction['booking_type']);
    $reference = hs_e($transaction['reference']);
    $paymentMethod = trim((string)($transaction['payment_method'] ?? '')) ?: 'To be confirmed';
    $instructions = nl2br(hs_e($transaction['payment_instructions'] ?? ''));
    $logo = 'https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png';
    $paymentLink = 'https://upi.pe/vikeshverma7-1@okhdfcbank?pn=Vikesh';

    $dateLabel = 'To be confirmed';
    if (!empty($transaction['start_date'])) {
        $dateLabel = date('d M Y', strtotime($transaction['start_date']));
        if (!empty($transaction['end_date'])) {
            $dateLabel .= ' – ' . date('d M Y', strtotime($transaction['end_date']));
        }
    }

    $rentalRows = '';
    $bookingDetails = trim((string)($transaction['customer_note'] ?? ''));
    if ($isRental) {
        $rentalRows =
            '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Number of rental days</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right"><strong>' . $days . '</strong></td></tr>' .
            '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Daily price</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">₹' . number_format($dailyRate, 2) . ' / day</td></tr>' .
            '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Quantity</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">' . $quantity . '</td></tr>';

        $guestLabel = stripos((string)$transaction['order_title'], '3-person') !== false ? ' for 3 guests' :
            (stripos((string)$transaction['order_title'], '4-person') !== false ? ' for 4 guests' : '');
        $calculatedDetails = $transaction['order_title'] . $guestLabel . ' for ' . $days . ' day' . ($days === 1 ? '' : 's') . '.';
        if ($bookingDetails === '' || stripos($bookingDetails, 'for how many days') !== false) {
            $bookingDetails = $calculatedDetails;
        } elseif (!str_contains(strtolower($bookingDetails), (string)$days . ' day')) {
            $bookingDetails = $calculatedDetails . "\n" . $bookingDetails;
        }
    }

    $advanceOptions = '';
    if ($total > 0 && $advance <= 0) {
        $advanceOptions =
            '<div style="margin:20px 0;padding:18px;background:#f3f8f4;border:1px solid #d7e5da;border-radius:12px">' .
            '<strong style="display:block;margin-bottom:10px">Advance booking options</strong>' .
            '<div style="line-height:1.8">25% advance: <strong>₹' . number_format($total * .25, 2) . '</strong><br>' .
            '30% advance: <strong>₹' . number_format($total * .30, 2) . '</strong><br>' .
            'Full payment: <strong>₹' . number_format($total, 2) . '</strong></div>' .
            '<a href="' . hs_e($paymentLink) . '" style="display:inline-block;margin-top:14px;padding:12px 18px;background:#1d6b48;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold">Pay booking advance</a>' .
            '</div>';
    }

    $html = '<!doctype html><html><body style="margin:0;background:#f3f6f3;font-family:Arial,sans-serif;color:#203027">' .
        '<div style="max-width:720px;margin:25px auto;background:#fff;border-radius:16px;overflow:hidden">' .
        '<div style="padding:20px 28px;background:#173f2b;color:#fff">' .
        '<img src="' . hs_e($logo) . '" width="190" alt="Himachal Stay" style="display:block;max-width:190px;height:auto;margin:0 0 12px">' .
        '<h1 style="margin:0;font-size:23px">Himachal Stay</h1><p style="margin:6px 0 0;color:#cbd9cf">Booking confirmation &amp; payment receipt</p></div>' .
        '<div style="padding:28px"><p>Dear ' . hs_e($transaction['customer_name']) . ',</p><p>Your booking has been recorded. Please review the confirmation below.</p>' .
        '<table style="width:100%;border-collapse:collapse;margin:22px 0">' .
        '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Reference</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right"><strong>' . $reference . '</strong></td></tr>' .
        '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Booking</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">' . $title . '</td></tr>' .
        '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Travel / rental dates</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">' . hs_e($dateLabel) . '</td></tr>' .
        $rentalRows .
        '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Total amount</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right"><strong>₹' . number_format($total, 2) . '</strong></td></tr>' .
        '<tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Advance received</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">₹' . number_format($advance, 2) . '</td></tr>' .
        '<tr><td style="padding:12px;background:#e8f2ea"><strong>Balance due</strong></td><td style="padding:12px;background:#e8f2ea;text-align:right"><strong>₹' . number_format($balance, 2) . '</strong></td></tr>' .
        '</table>' .
        '<p><strong>Payment status:</strong> ' . hs_e(ucwords(str_replace('_', ' ', $transaction['payment_status']))) .
        '<br><strong>Payment method:</strong> ' . hs_e($paymentMethod) . '</p>' .
        $advanceOptions .
        ($instructions ? '<div style="padding:15px;background:#f4f7f4;border-radius:10px"><strong>Payment instructions</strong><p>' . $instructions . '</p></div>' : '') .
        ($bookingDetails !== '' ? '<div style="margin-top:18px"><strong>Booking details</strong><p style="line-height:1.6">' . nl2br(hs_e($bookingDetails)) . '</p></div>' : '') .
        '<p style="margin-top:25px">For help, call or WhatsApp <strong>+91 9816075319</strong>.</p>' .
        '<p>Thank you for choosing Himachal Stay.</p></div></div></body></html>';

    $subject = 'Booking confirmation ' . $transaction['reference'] . ' | Himachal Stay';
    try {
        hs_smtp_send($recipient, $subject, $html, hs_setting('email_from', 'info@himachalstay.in'));
        $pdo->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status) VALUES (?,?,'email',?,'sent')")
            ->execute([$kind, $id, $recipient]);
        $table = $kind === 'rental' ? 'rentals' : 'bookings';
        $pdo->prepare("UPDATE $table SET confirmation_sent_at=NOW(),receipt_sent_at=NOW() WHERE id=?")->execute([$id]);
    } catch (Throwable $exception) {
        $pdo->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status,error_message) VALUES (?,?,'email',?,'failed',?)")
            ->execute([$kind, $id, $recipient, mb_substr($exception->getMessage(), 0, 2000)]);
        throw $exception;
    }
}
