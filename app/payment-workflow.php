<?php
declare(strict_types=1);

function hs_payment_secret(): string
{
    $secret = hs_setting('payment_confirmation_secret');
    if ($secret === '') {
        $secret = bin2hex(random_bytes(32));
        hs_set_setting('payment_confirmation_secret', $secret, true);
    }
    return $secret;
}

function hs_public_base_url(): string
{
    $configured = rtrim(hs_setting('public_base_url'), '/');
    if ($configured !== '') {
        return $configured;
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
    return ($https ? 'https' : 'http') . '://' . ($host ?: 'localhost');
}

function hs_payment_transaction(string $kind, int $id): ?array
{
    if ($kind === 'rental') {
        $stmt = hs_db()->prepare(
            "SELECT r.*,i.name AS order_title,i.price_per_day AS daily_rate,
                    'Rental accessories' AS booking_type,NULL AS destination
             FROM rentals r JOIN rental_items i ON i.id=r.item_id
             WHERE r.id=? AND r.deleted_at IS NULL"
        );
    } else {
        $stmt = hs_db()->prepare("SELECT *,NULL AS daily_rate FROM bookings WHERE id=? AND deleted_at IS NULL");
    }
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function hs_transaction_signature(string $kind, int $id, string $reference): string
{
    return hash_hmac('sha256', $kind . '|' . $id . '|' . $reference, hs_payment_secret());
}

function hs_valid_transaction_signature(string $kind, int $id, string $reference, string $signature): bool
{
    return $signature !== '' && hash_equals(hs_transaction_signature($kind, $id, $reference), $signature);
}

function hs_public_receipt_url(string $kind, array $transaction, bool $download = false): string
{
    $query = [
        'kind' => $kind,
        'id' => (int)$transaction['id'],
        'sig' => hs_transaction_signature($kind, (int)$transaction['id'], (string)$transaction['reference']),
    ];
    if ($download) {
        $query['download'] = 1;
    }
    return hs_public_base_url() . '/receipt.php?' . http_build_query($query);
}

function hs_payment_confirmation_url(string $kind, array $transaction): string
{
    return hs_public_base_url() . '/payment-confirmation.php?' . http_build_query([
        'kind' => $kind,
        'id' => (int)$transaction['id'],
        'sig' => hs_transaction_signature($kind, (int)$transaction['id'], (string)$transaction['reference']),
    ]);
}

function hs_payment_link(): string
{
    return hs_setting('payment_link', 'https://upi.pe/vikeshverma7-1@okhdfcbank?pn=Vikesh');
}

function hs_status_label(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}

function hs_rental_days(array $transaction): int
{
    if (empty($transaction['start_date'])) {
        return 0;
    }
    if (empty($transaction['end_date'])) {
        return 1;
    }
    $start = new DateTimeImmutable((string)$transaction['start_date']);
    $end = new DateTimeImmutable((string)$transaction['end_date']);
    return max(1, (int)$start->diff($end)->format('%a'));
}
