<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/booking-amount-repair-v2.php';
$pdo = hs_db();
$ids = $pdo->query('SELECT id FROM bookings WHERE deleted_at IS NULL AND (amount IS NULL OR amount<=0)')->fetchAll(PDO::FETCH_COLUMN);
$repaired = 0;
foreach ($ids as $id) {
    if (hs_repair_booking_amount($pdo, (int)$id) > 0) {
        $repaired++;
    }
}
echo "Repaired {$repaired} booking amount(s).\n";
