<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$pdo=hs_db();
$admin=hs_require_admin();
$kind=($_GET['kind']??'booking')==='rental'?'rental':'booking';
$id=(int)($_GET['id']??0);
if($id<1){http_response_code(404);exit('Transaction not found.');}

function load_transaction(PDO $pdo,string $kind,int $id):?array{
    if($kind==='rental'){
        $stmt=$pdo->prepare("SELECT r.*,i.name AS order_title,'Rental accessories' AS booking_type,NULL AS destination
            FROM rentals r JOIN rental_items i ON i.id=r.item_id WHERE r.id=? AND r.deleted_at IS NULL");
    }else{
        $stmt=$pdo->prepare("SELECT * FROM bookings WHERE id=? AND deleted_at IS NULL");
    }
    $stmt->execute([$id]);
    return $stmt->fetch()?:null;
}
$transaction=load_transaction($pdo,$kind,$id);
if(!$transaction){http_response_code(404);exit('Transaction not found.');}
$backUrl=$kind==='rental'?'rental-orders.php':'orders.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    hs_check_csrf();
    $action=(string)($_POST['action']??'');
    try{
        if($action==='update_payment'){
            $table=$kind==='rental'?'rentals':'bookings';
            $allowedPayment=['unpaid','receipt_submitted','online_paid','deposit_paid','partial','paid','refunded'];
            $payment=in_array($_POST['payment_status']??'', $allowedPayment,true)?$_POST['payment_status']:'unpaid';
            $amount=$_POST['amount']!==''?(float)$_POST['amount']:null;
            $advance=$_POST['advance_amount']!==''?(float)$_POST['advance_amount']:null;
            $stmt=$pdo->prepare("UPDATE $table SET amount=?,advance_amount=?,payment_status=?,payment_method=?,
                payment_reference=?,payment_due_date=?,payment_instructions=?,status=? WHERE id=?");
            $stmt->execute([$amount,$advance,$payment,trim((string)$_POST['payment_method'])?:null,
                trim((string)$_POST['payment_reference'])?:null,$_POST['payment_due_date']?:null,
                trim((string)$_POST['payment_instructions'])?:null,$_POST['status'],$id]);
            $_SESSION['hs_receipt_flash']='Payment and booking details updated.';
        }elseif($action==='send_email'){
            $transaction=load_transaction($pdo,$kind,$id);
            $recipient=filter_var(trim((string)($_POST['recipient']??'')),FILTER_VALIDATE_EMAIL);
            if(!$recipient)throw new RuntimeException('A valid customer email address is required.');
            if(hs_setting('email_enabled')!=='1')throw new RuntimeException('Email delivery is disabled. Add production SMTP/mail settings in Integrations first.');
            $subject='Booking confirmation '.$transaction['reference'].' | Himachal Stay';
            $html=receipt_email_html($transaction,$kind);
            $headers=[
                'MIME-Version: 1.0',
                'Content-Type: text/html; charset=UTF-8',
                'From: Himachal Stay <'.hs_setting('email_from','Info@himachalstay.in').'>',
                'Reply-To: '.hs_setting('email_from','Info@himachalstay.in'),
            ];
            $sent=@mail($recipient,$subject,$html,implode("\r\n",$headers));
            $log=$pdo->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status,error_message) VALUES (?,?,?,?,?,?)");
            $log->execute([$kind,$id,'email',$recipient,$sent?'sent':'failed',$sent?null:'PHP mail transport rejected the message']);
            if(!$sent)throw new RuntimeException('The receipt was prepared, but the local mail transport could not deliver it. SMTP is required.');
            $table=$kind==='rental'?'rentals':'bookings';
            $pdo->prepare("UPDATE $table SET confirmation_sent_at=NOW(),receipt_sent_at=NOW() WHERE id=?")->execute([$id]);
            $_SESSION['hs_receipt_flash']='Confirmation and receipt emailed successfully.';
        }
    }catch(Throwable $e){
        $_SESSION['hs_receipt_error']=$e->getMessage();
    }
    header('Location: '.$_SERVER['REQUEST_URI']);
    exit;
}

$transaction=load_transaction($pdo,$kind,$id);
$total=$transaction['amount']!==null?(float)$transaction['amount']:0;
$advance=$transaction['advance_amount']!==null?(float)$transaction['advance_amount']:0;
$balance=max(0,$total-$advance);
$phone=preg_replace('/\D+/','',(string)$transaction['phone']);
if(strlen($phone)===10)$phone='91'.$phone;
$whatsappText=receipt_plain_text($transaction,$kind);
$whatsappUrl='https://wa.me/'.$phone.'?text='.rawurlencode($whatsappText);

if(isset($_GET['download'])){
    $pdo->prepare("INSERT INTO communication_log (transaction_kind,transaction_id,channel,recipient,status) VALUES (?,?, 'download',?,'opened')")->execute([$kind,$id,$transaction['email']]);
    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Disposition: attachment; filename="Himachal-Stay-'.$transaction['reference'].'.html"');
    echo receipt_document($transaction,$kind);
    exit;
}
$flash=$_SESSION['hs_receipt_flash']??'';
$error=$_SESSION['hs_receipt_error']??'';
unset($_SESSION['hs_receipt_flash'],$_SESSION['hs_receipt_error']);
$defaultInstructions=trim(implode("\n\n",array_filter([
    hs_setting('payment_upi_id')?'UPI ID: '.hs_setting('payment_upi_id'):'',
    hs_setting('payment_link')?'Payment link: '.hs_setting('payment_link'):'',
    hs_setting('payment_bank_details'),
])));
$instructions=$transaction['payment_instructions']?:$defaultInstructions;
$statuses=$kind==='rental'
    ?['enquiry','wait_for_approval','approved','reserved','collected','returned','rejected','cancelled']
    :['pending','wait_for_approval','approved','confirmed','departed','in_progress','completed','rejected','cancel','cancelled'];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title><?=hs_e($transaction['reference'])?> | Receipt</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="assets/receipt.css"></head><body class="admin-page receipt-page">
<aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
<nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><a class="<?=$kind==='booking'?'active':''?>" href="orders.php">Booking Orders</a><a class="<?=$kind==='rental'?'active':''?>" href="rental-orders.php">Rental Orders</a><a href="index.php?page=integrations">Integrations</a></nav>
<div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main receipt-main"><header class="admin-header"><div><a class="receipt-back" href="<?=$backUrl?>">← Back to orders</a><h1>Booking confirmation & receipt</h1><p><?=hs_e($transaction['reference'])?> · <?=hs_e($transaction['customer_name'])?></p></div></header>
<?php if($flash):?><div class="alert success"><?=hs_e($flash)?></div><?php endif;if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?>
<section class="receipt-actions"><button onclick="window.print()">Print receipt</button><a href="?<?=http_build_query(['kind'=>$kind,'id'=>$id,'download'=>1])?>">Download receipt</a><?php if($phone):?><a class="whatsapp" href="<?=hs_e($whatsappUrl)?>" target="_blank" rel="noopener">Share on WhatsApp</a><?php endif;?><button type="button" data-copy-receipt>Copy confirmation</button></section>
<div class="receipt-layout">
<section class="receipt-paper" id="receiptPaper"><?=receipt_body($transaction,$kind)?></section>
<aside class="receipt-controls">
<section class="panel"><h2>Payment & booking</h2><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="update_payment">
<div class="form-row"><label>Total amount ₹<input type="number" step=".01" min="0" name="amount" value="<?=hs_e($transaction['amount']??'')?>"></label><label>Advance received ₹<input type="number" step=".01" min="0" name="advance_amount" value="<?=hs_e($transaction['advance_amount']??'')?>"></label></div>
<div class="balance-box"><span>Balance due</span><strong>₹<?=number_format($balance,2)?></strong></div>
<div class="form-row"><label>Payment method<select name="payment_method"><option value="">Select method</option><?php foreach(['UPI','Bank Transfer','Cash','Card','Payment Link','Google Pay','PhonePe'] as $method):?><option <?=($transaction['payment_method']??'')===$method?'selected':''?>><?=$method?></option><?php endforeach;?></select></label><label>Payment status<select name="payment_status"><?php foreach(['unpaid','receipt_submitted','deposit_paid','partial','online_paid','paid','refunded'] as $status):?><option value="<?=$status?>" <?=$transaction['payment_status']===$status?'selected':''?>><?=ucwords(str_replace('_',' ',$status))?></option><?php endforeach;?></select></label></div>
<div class="form-row"><label>Payment reference<input name="payment_reference" value="<?=hs_e($transaction['payment_reference']??'')?>"></label><label>Payment due date<input type="date" name="payment_due_date" value="<?=hs_e($transaction['payment_due_date']??'')?>"></label></div>
<label>Order status<select name="status"><?php foreach($statuses as $status):?><option value="<?=$status?>" <?=$transaction['status']===$status?'selected':''?>><?=ucwords(str_replace('_',' ',$status))?></option><?php endforeach;?></select></label>
<label>Payment instructions<textarea name="payment_instructions" rows="5" placeholder="UPI ID, bank details, or payment link"><?=hs_e($instructions)?></textarea></label><button>Save payment details</button></form></section>
<section class="panel"><h2>Email customer</h2><p>Sends booking confirmation, receipt, payment summary, travel dates, and contact details.</p><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="send_email"><label>Recipient<input type="email" name="recipient" value="<?=hs_e($transaction['email']??'')?>" required></label><button>Send confirmation & receipt</button></form><?php if($transaction['confirmation_sent_at']):?><small>Last confirmation: <?=hs_e($transaction['confirmation_sent_at'])?></small><?php endif;?></section>
</aside></div></main>
<textarea id="receiptCopyText" hidden><?=hs_e($whatsappText)?></textarea><script>document.querySelector('[data-copy-receipt]')?.addEventListener('click',async(e)=>{await navigator.clipboard.writeText(document.querySelector('#receiptCopyText').value);e.currentTarget.textContent='Copied ✓';});</script></body></html>
<?php
function receipt_body(array $t,string $kind):string{
    $total=$t['amount']!==null?(float)$t['amount']:0;$advance=$t['advance_amount']!==null?(float)$t['advance_amount']:0;$balance=max(0,$total-$advance);
    $dates=array_filter([$t['start_date']??null,$t['end_date']??null]);
    ob_start();?>
<header><div class="receipt-brand"><span>HS</span><div><strong>Himachal Stay</strong><small>Shimla, Himachal Pradesh · +91 9816075319</small></div></div><div><small>Receipt / Booking reference</small><strong><?=hs_e($t['reference'])?></strong></div></header>
<div class="receipt-status"><span><?=hs_e(ucwords(str_replace('_',' ',$t['status'])))?></span><span><?=hs_e(ucwords(str_replace('_',' ',$t['payment_status'])))?></span></div>
<section><h2><?=hs_e($t['order_title']?:$t['booking_type'])?></h2><p><?=hs_e($t['destination']??'')?><?= $dates?' · '.hs_e(implode(' to ',$dates)):''?></p></section>
<div class="receipt-grid"><section><small>Customer</small><strong><?=hs_e($t['customer_name'])?></strong><p><?=hs_e($t['phone'])?><br><?=hs_e($t['email']??'')?></p></section><section><small>Service</small><strong><?=hs_e($t['booking_type'])?></strong><p>Guests / Quantity: <?=hs_e((string)($kind==='rental'?($t['quantity']??1):($t['guests']??1)))?></p></section></div>
<table><tr><th>Description</th><th>Amount</th></tr><tr><td><?=hs_e($t['order_title']?:$t['booking_type'])?></td><td>₹<?=number_format($total,2)?></td></tr><tr><td>Advance received</td><td>- ₹<?=number_format($advance,2)?></td></tr><tr class="receipt-total"><td>Balance due</td><td>₹<?=number_format($balance,2)?></td></tr></table>
<?php if(!empty($t['payment_method'])||!empty($t['payment_reference'])):?><section class="receipt-payment"><strong>Payment details</strong><p><?=hs_e($t['payment_method']??'')?><?=!empty($t['payment_reference'])?' · Reference: '.hs_e($t['payment_reference']):''?></p></section><?php endif;?>
<?php if(!empty($t['payment_instructions'])):?><section class="receipt-payment"><strong>How to pay</strong><p><?=nl2br(hs_e($t['payment_instructions']))?></p></section><?php endif;?>
<?php if(!empty($t['customer_note'])):?><section class="receipt-note"><strong>Booking details</strong><p><?=nl2br(hs_e($t['customer_note']))?></p></section><?php endif;?>
<footer><strong>Thank you for choosing Himachal Stay.</strong><p>This confirmation is subject to availability, payment clearance, and the agreed cancellation policy.</p></footer>
<?php return (string)ob_get_clean();
}
function receipt_document(array $t,string $kind):string{return '<!doctype html><html><head><meta charset="utf-8"><title>'.hs_e($t['reference']).'</title><style>body{font-family:Arial;max-width:800px;margin:35px auto;color:#203027}header,.receipt-grid{display:flex;justify-content:space-between}.receipt-brand{display:flex;gap:12px}.receipt-brand>span{padding:15px;background:#d8ef69;border-radius:12px}section{padding:15px 0}table{width:100%;border-collapse:collapse}th,td{padding:12px;border-bottom:1px solid #ddd;text-align:left}.receipt-total{font-size:18px;font-weight:bold}.receipt-status span{display:inline-block;padding:6px 10px;background:#edf3ee;border-radius:20px;margin:15px 5px 0 0}footer{margin-top:30px;padding-top:20px;border-top:2px solid #203027}</style></head><body>'.receipt_body($t,$kind).'</body></html>';}
function receipt_email_html(array $t,string $kind):string{return '<div style="font-family:Arial,sans-serif;max-width:760px;margin:auto;color:#203027"><p>Dear '.hs_e($t['customer_name']).',</p><p>Your booking details and payment receipt from Himachal Stay are below.</p>'.receipt_body($t,$kind).'</div>';}
function receipt_plain_text(array $t,string $kind):string{
    $total=$t['amount']!==null?(float)$t['amount']:0;$advance=$t['advance_amount']!==null?(float)$t['advance_amount']:0;$balance=max(0,$total-$advance);
    return "HIMACHAL STAY - BOOKING CONFIRMATION\nReference: {$t['reference']}\nCustomer: {$t['customer_name']}\nBooking: ".($t['order_title']?:$t['booking_type'])."\nTravel/Rental date: ".($t['start_date']??'To be confirmed')."\nTotal: ₹".number_format($total,2)."\nAdvance: ₹".number_format($advance,2)."\nBalance: ₹".number_format($balance,2)."\nPayment status: ".ucwords(str_replace('_',' ',$t['payment_status']))."\n\nThank you for choosing Himachal Stay.\nContact: +91 9816075319";
}
