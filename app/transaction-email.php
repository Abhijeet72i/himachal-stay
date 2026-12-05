<?php
declare(strict_types=1);
require_once __DIR__.'/smtp-mailer.php';

function hs_email_transaction(string $kind,int $id,string $recipient):void
{
    $pdo=hs_db();
    if($kind==='rental'){
        $stmt=$pdo->prepare("SELECT r.*,i.name order_title,'Rental accessories' booking_type FROM rentals r JOIN rental_items i ON i.id=r.item_id WHERE r.id=? AND r.deleted_at IS NULL");
    }else{
        $stmt=$pdo->prepare("SELECT * FROM bookings WHERE id=? AND deleted_at IS NULL");
    }
    $stmt->execute([$id]);
    $t=$stmt->fetch();
    if(!$t)throw new RuntimeException('Transaction not found.');
    $total=$t['amount']!==null?(float)$t['amount']:0;
    $advance=$t['advance_amount']!==null?(float)$t['advance_amount']:0;
    $balance=max(0,$total-$advance);
    $title=hs_e($t['order_title']?:$t['booking_type']);
    $reference=hs_e($t['reference']);
    $instructions=nl2br(hs_e($t['payment_instructions']??''));
    $html='<!doctype html><html><body style="margin:0;background:#f3f6f3;font-family:Arial,sans-serif;color:#203027">
    <div style="max-width:720px;margin:25px auto;background:#fff;border-radius:16px;overflow:hidden">
    <div style="padding:24px 28px;background:#173f2b;color:#fff"><h1 style="margin:0;font-size:23px">Himachal Stay</h1><p style="margin:6px 0 0;color:#cbd9cf">Booking confirmation & payment receipt</p></div>
    <div style="padding:28px"><p>Dear '.hs_e($t['customer_name']).',</p><p>Your booking has been recorded. Please review the confirmation below.</p>
    <table style="width:100%;border-collapse:collapse;margin:22px 0">
    <tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Reference</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right"><strong>'.$reference.'</strong></td></tr>
    <tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Booking</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">'.$title.'</td></tr>
    <tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Travel / rental date</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">'.hs_e($t['start_date']??'To be confirmed').'</td></tr>
    <tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Total amount</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">₹'.number_format($total,2).'</td></tr>
    <tr><td style="padding:10px;border-bottom:1px solid #e2e7e3">Advance received</td><td style="padding:10px;border-bottom:1px solid #e2e7e3;text-align:right">₹'.number_format($advance,2).'</td></tr>
    <tr><td style="padding:12px;background:#e8f2ea"><strong>Balance due</strong></td><td style="padding:12px;background:#e8f2ea;text-align:right"><strong>₹'.number_format($balance,2).'</strong></td></tr>
    </table>
    <p><strong>Payment status:</strong> '.hs_e(ucwords(str_replace('_',' ',$t['payment_status']))).'<br><strong>Payment method:</strong> '.hs_e($t['payment_method']??'To be confirmed').'</p>'.
    ($instructions?'<div style="padding:15px;background:#f4f7f4;border-radius:10px"><strong>Payment instructions</strong><p>'.$instructions.'</p></div>':'').
    (!empty($t['customer_note'])?'<div style="margin-top:18px"><strong>Booking details</strong><p style="line-height:1.6">'.nl2br(hs_e($t['customer_note'])).'</p></div>':'').
    '<p style="margin-top:25px">For help, call or WhatsApp <strong>+91 9816075319</strong>.</p><p>Thank you for choosing Himachal Stay.</p></div></div></body></html>';
    $subject='Booking confirmation '.$t['reference'].' | Himachal Stay';
    try{
        hs_smtp_send($recipient,$subject,$html,hs_setting('email_from','info@himachalstay.in'));
        $pdo->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status) VALUES (?,?, 'email',?,'sent')")->execute([$kind,$id,$recipient]);
        $table=$kind==='rental'?'rentals':'bookings';
        $pdo->prepare("UPDATE $table SET confirmation_sent_at=NOW(),receipt_sent_at=NOW() WHERE id=?")->execute([$id]);
    }catch(Throwable $e){
        $pdo->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status,error_message) VALUES (?,?, 'email',?,'failed',?)")->execute([$kind,$id,$recipient,mb_substr($e->getMessage(),0,2000)]);
        throw $e;
    }
}
