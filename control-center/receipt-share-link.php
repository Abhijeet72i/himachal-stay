<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/payment-workflow.php';
hs_require_admin();
$kind = ($_GET['kind'] ?? '') === 'rental' ? 'rental' : 'booking';
$id = (int)($_GET['id'] ?? 0);
$transaction = hs_payment_transaction($kind, $id);
if (!$transaction) hs_json_response(['ok'=>false,'message'=>'Transaction not found'],404);
hs_json_response([
    'ok'=>true,
    'receipt_url'=>hs_public_receipt_url($kind,$transaction),
    'download_url'=>hs_public_receipt_url($kind,$transaction,true),
    'payment_url'=>hs_payment_confirmation_url($kind,$transaction),
]);
