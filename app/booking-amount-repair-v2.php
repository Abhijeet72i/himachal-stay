<?php
declare(strict_types=1);

function hs_booking_estimate_from_row(array $row): float
{
    $details = json_decode((string)($row['lead_details_json'] ?? ''), true);
    if (is_array($details)) {
        $estimate = (float)($details['estimate'] ?? $details['pricing']['total'] ?? 0);
        if ($estimate > 0) {
            return $estimate;
        }
    }

    $sources = [
        (string)($row['customer_note'] ?? ''),
        (string)($row['lead_message'] ?? ''),
    ];
    foreach ($sources as $source) {
        if (preg_match('/Estimate\s*(?:₹|Rs\.?)?\s*([\d,]+(?:\.\d+)?)/iu', $source, $match)) {
            $estimate = (float)str_replace(',', '', $match[1]);
            if ($estimate > 0) {
                return $estimate;
            }
        }
    }
    return 0.0;
}

function hs_repair_booking_amount(PDO $pdo, int $bookingId): float
{
    $stmt = $pdo->prepare(
        'SELECT b.id,b.amount,b.advance_amount,b.payment_status,b.customer_note,
                l.details_json AS lead_details_json,l.message AS lead_message
         FROM bookings b
         LEFT JOIN leads l ON l.id=b.lead_id
         WHERE b.id=? AND b.deleted_at IS NULL'
    );
    $stmt->execute([$bookingId]);
    $row = $stmt->fetch();
    if (!$row) {
        return 0.0;
    }

    $current = (float)($row['amount'] ?? 0);
    if ($current > 0) {
        return $current;
    }

    $estimate = hs_booking_estimate_from_row($row);
    if ($estimate <= 0) {
        return 0.0;
    }

    $advance = $row['advance_amount'];
    if (in_array((string)$row['payment_status'], ['paid','online_paid'], true) && (float)($advance ?? 0) <= 0) {
        $advance = $estimate;
    }
    $update = $pdo->prepare('UPDATE bookings SET amount=?,advance_amount=? WHERE id=? AND (amount IS NULL OR amount<=0)');
    $update->execute([$estimate, $advance, $bookingId]);
    return $estimate;
}
