<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
hs_require_admin();
$kind = ($_GET['kind'] ?? '') === 'rental' ? 'rental' : 'booking';
$id = (int)($_GET['id'] ?? 0);
$stmt = hs_db()->prepare('SELECT id,amount,payment_type,payment_method,payment_reference,status,created_at FROM payment_submissions WHERE transaction_kind=? AND transaction_id=? ORDER BY id DESC LIMIT 10');
$stmt->execute([$kind,$id]);
hs_json_response(['ok'=>true,'items'=>$stmt->fetchAll()]);
