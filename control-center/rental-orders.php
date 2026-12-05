<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$pdo = hs_db();
$admin = hs_require_admin();
$statuses = [
    'enquiry'=>'Enquiry','wait_for_approval'=>'Wait for Approval','approved'=>'Approved',
    'reserved'=>'Reserved','collected'=>'Collected','returned'=>'Returned',
    'rejected'=>'Rejected','cancelled'=>'Cancelled',
];
$payments = [
    'unpaid'=>'Unpaid','receipt_submitted'=>'Receipt Submitted','online_paid'=>'Online Paid',
    'deposit_paid'=>'Deposit Paid','partial'=>'Partially Paid','paid'=>'Paid','refunded'=>'Refunded',
];
$paymentMethods = ['To be confirmed','UPI','Card','Bank transfer','Cash','Payment link','UPI / Cash / Bank'];
$items = $pdo->query('SELECT * FROM rental_items WHERE active=1 ORDER BY name')->fetchAll();


function hs_next_rental_reference(PDO $pdo): string
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM rentals WHERE reference LIKE ?');
    $stmt->execute(['rentingorder#%']);
    return 'rentingorder#' . ((int)$stmt->fetchColumn() + 1);
}

function hs_rental_display_reference(array $r): string
{
    $reference = (string)($r['reference'] ?? '');
    if (preg_match('/^rentingorder#\d+$/i', $reference)) { return $reference; }
    return 'rentingorder#' . (int)($r['id'] ?? 0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    try {
        if ($action === 'rental_action' && $id) {
            $next = (string)($_POST['next_status'] ?? '');
            if ($next === 'delete') {
                $pdo->prepare('UPDATE rentals SET deleted_at=NOW() WHERE id=?')->execute([$id]);
            } elseif (isset($statuses[$next])) {
                $pdo->prepare('UPDATE rentals SET status=? WHERE id=? AND deleted_at IS NULL')->execute([$next,$id]);
            }
        } elseif ($action === 'rental_save') {
            $values = [
                trim((string)$_POST['customer_name']),trim((string)$_POST['email'])?:null,trim((string)$_POST['phone']),
                (int)$_POST['item_id'],max(1,(int)$_POST['quantity']),$_POST['booking_date']?:null,
                $_POST['start_date']?:null,$_POST['end_date']?:null,$_POST['amount']!==''?(float)$_POST['amount']:null,
                $_POST['payment_status'],trim((string)$_POST['payment_method'])?:null,
                trim((string)$_POST['payment_reference'])?:null,$_POST['status'],
                trim((string)$_POST['customer_note'])?:null,trim((string)$_POST['notes'])?:null,
            ];
            if ($id) {
                $sql='UPDATE rentals SET customer_name=?,email=?,phone=?,item_id=?,quantity=?,booking_date=?,start_date=?,
                    end_date=?,amount=?,payment_status=?,payment_method=?,payment_reference=?,status=?,customer_note=?,notes=?
                    WHERE id=? AND deleted_at IS NULL';
                $pdo->prepare($sql)->execute([...$values,$id]);
            } else {
                $reference=hs_next_rental_reference($pdo);
                $sql='INSERT INTO rentals (reference,customer_name,email,phone,item_id,quantity,booking_date,start_date,end_date,
                    amount,payment_status,payment_method,payment_reference,status,customer_note,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
                $pdo->prepare($sql)->execute([$reference,...$values]);
            }
        } elseif ($action === 'inventory_save') {
            $itemId=(int)($_POST['item_id']??0);
            $values=[trim((string)$_POST['name']),$_POST['price_per_day']!==''?(float)$_POST['price_per_day']:null,
                isset($_POST['price_on_demand'])?1:0,max(0,(int)$_POST['quantity']),isset($_POST['active'])?1:0,
                trim((string)$_POST['item_notes'])?:null];
            if ($itemId) {
                $pdo->prepare('UPDATE rental_items SET name=?,price_per_day=?,price_on_demand=?,quantity=?,active=?,notes=? WHERE id=?')->execute([...$values,$itemId]);
            } else {
                $pdo->prepare('INSERT INTO rental_items (name,price_per_day,price_on_demand,quantity,active,notes) VALUES (?,?,?,?,?,?)')->execute($values);
            }
        }
        $_SESSION['hs_flash']='Rental transaction updated successfully.';
    } catch(Throwable $e) {
        $_SESSION['hs_flash_error']=$e->getMessage();
    }
    header('Location: rental-orders.php');
    exit;
}

$tab=(string)($_GET['tab']??'all');
$q=trim((string)($_GET['q']??''));
$itemId=(int)($_GET['item']??0);
$payment=trim((string)($_GET['payment']??''));
$from=trim((string)($_GET['date_from']??''));
$to=trim((string)($_GET['date_to']??''));
$tabs=['all'=>'All']+$statuses+['receipt_submitted'=>'Receipt Submitted','online_paid'=>'Online Paid','deposit_paid'=>'Deposit Paid','paid'=>'Paid'];
if(!isset($tabs[$tab]))$tab='all';
$where=['r.deleted_at IS NULL'];$params=[];
if(isset($statuses[$tab])){$where[]='r.status=?';$params[]=$tab;}
elseif(isset($payments[$tab])){$where[]='r.payment_status=?';$params[]=$tab;}
if($q!==''){$where[]='(r.reference LIKE ? OR r.customer_name LIKE ? OR r.phone LIKE ? OR r.email LIKE ? OR i.name LIKE ?)';$like="%$q%";array_push($params,$like,$like,$like,$like,$like);}
if($itemId){$where[]='r.item_id=?';$params[]=$itemId;}
if(isset($payments[$payment])){$where[]='r.payment_status=?';$params[]=$payment;}
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$from)){$where[]='r.booking_date>=?';$params[]=$from;}
if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$to)){$where[]='r.booking_date<=?';$params[]=$to;}
$stmt=$pdo->prepare('SELECT r.*,i.name item_name,i.quantity stock_quantity FROM rentals r JOIN rental_items i ON i.id=r.item_id WHERE '.implode(' AND ',$where).' ORDER BY r.created_at DESC LIMIT 500');
$stmt->execute($params);$rentals=$stmt->fetchAll();
$counts=['all'=>(int)$pdo->query('SELECT COUNT(*) FROM rentals WHERE deleted_at IS NULL')->fetchColumn()];
foreach($tabs as $key=>$label){if($key==='all')continue;$field=isset($statuses[$key])?'status':'payment_status';$s=$pdo->prepare("SELECT COUNT(*) FROM rentals WHERE deleted_at IS NULL AND $field=?");$s->execute([$key]);$counts[$key]=(int)$s->fetchColumn();}
$viewId=(int)($_GET['view']??0);$selected=null;
if($viewId){$s=$pdo->prepare('SELECT r.*,l.source FROM rentals r LEFT JOIN leads l ON l.id=r.lead_id WHERE r.id=? AND r.deleted_at IS NULL');$s->execute([$viewId]);$selected=$s->fetch()?:null;}
$flash=$_SESSION['hs_flash']??'';$flashError=$_SESSION['hs_flash_error']??'';unset($_SESSION['hs_flash'],$_SESSION['hs_flash_error']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive"><title>Rental Orders | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="assets/orders.css"></head>
<body class="admin-page"><aside class="sidebar">
<a class="admin-logo" href="index.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
<nav><a href="index.php">Overview</a><a href="index.php?page=leads">Leads</a><a href="orders.php">Tour Bookings</a><a href="taxi-orders.php">Taxi Orders</a><a href="hotel-orders.php">Hotel Orders</a><a href="index.php?page=planner">Tour Planner</a><a class="active" href="rental-orders.php">Rental Orders</a><a href="index.php?page=integrations">Integrations</a></nav>
<div class="sidebar-user"><strong><?= hs_e($admin['name']) ?></strong><small><?= hs_e($admin['email']) ?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main orders-main"><header class="admin-header"><button class="menu-toggle" type="button">&#9776;</button><div><h1>Rental management</h1><p>Accessories, availability, payments, pickup, and returns.</p></div><button class="new-order-button" data-new-rental>+ Add rental</button></header>
<?php if($flash):?><div class="alert success"><?=hs_e($flash)?></div><?php endif;if($flashError):?><div class="alert error"><?=hs_e($flashError)?></div><?php endif;?>
<section class="stat-grid inventory-grid"><?php foreach($items as $item):?><article><small><?=hs_e($item['name'])?></small><strong><?= (int)$item['quantity']?></strong><span><?= $item['price_on_demand']?'Price on demand':'&#8377;'.number_format((float)$item['price_per_day']).'/day'?></span></article><?php endforeach;?></section>
<nav class="order-tabs"><?php foreach($tabs as $key=>$label):?><a class="<?=$tab===$key?'active':''?>" href="?tab=<?=$key?>"><?=hs_e($label)?><span><?=$counts[$key]??0?></span></a><?php endforeach;?></nav>
<section class="order-panel"><div class="order-panel-title"><span>&#10003;</span><div><strong>Rental Transaction Orders</strong><small><?=count($rentals)?> matching order<?=count($rentals)===1?'':'s'?></small></div></div>
<form class="order-filters" method="get"><input type="hidden" name="tab" value="<?=hs_e($tab)?>"><label class="order-search"><span>&#128269;</span><input name="q" value="<?=hs_e($q)?>" placeholder="Order, customer, phone, item..."></label>
<select name="item"><option value="0">All accessories</option><?php foreach($items as $item):?><option value="<?=$item['id']?>" <?=$itemId===$item['id']?'selected':''?>><?=hs_e($item['name'])?></option><?php endforeach;?></select>
<select name="payment"><option value="">All payments</option><?php foreach($payments as $key=>$label):?><option value="<?=$key?>" <?=$payment===$key?'selected':''?>><?=hs_e($label)?></option><?php endforeach;?></select>
<input type="date" name="date_from" value="<?=hs_e($from)?>"><input type="date" name="date_to" value="<?=hs_e($to)?>"><button>Apply filters</button><a href="rental-orders.php?tab=<?=hs_e($tab)?>">Reset</a></form>
<div class="order-table-wrap"><table class="order-table"><thead><tr><th>Order</th><th>Contact Detail</th><th>Accessory</th><th>Customer's Note</th><th>Rental Dates</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php if(!$rentals):?><tr><td colspan="9" class="empty">No rental orders match these filters.</td></tr><?php endif;?>
<?php foreach($rentals as $r):?><tr>
<td><strong class="order-number"><?=hs_e(hs_rental_display_reference($r))?> <small>&middot; <?=date('M d, Y',strtotime($r['created_at']))?></small></strong><a class="order-name" href="?view=<?=$r['id']?>"><?=hs_e($r['reference'])?></a></td>
<td><strong><?=hs_e($r['customer_name'])?></strong><span><?=hs_e($r['phone'])?></span><?php if($r['email']):?><a href="mailto:<?=hs_e($r['email'])?>"><?=hs_e($r['email'])?></a><?php endif;?></td>
<td><strong><?=hs_e($r['item_name'])?></strong><span>Qty: <?=(int)$r['quantity']?> &middot; Stock: <?=(int)$r['stock_quantity']?></span></td>
<td class="customer-note"><?=nl2br(hs_e($r['customer_note']?:'-'))?></td><td><?=hs_e($r['start_date']?:'-')?><small><?= $r['end_date']?'to '.hs_e($r['end_date']):''?></small></td>
<td><strong class="amount"><?=$r['amount']!==null?'&#8377;'.number_format((float)$r['amount'],2):'On request'?></strong></td>
<td><span class="order-state payment <?=hs_e($r['payment_status'])?>"><?=hs_e($payments[$r['payment_status']]??$r['payment_status'])?></span></td>
<td><span class="order-state status <?=hs_e($r['status'])?>"><?=hs_e($statuses[$r['status']]??$r['status'])?></span></td>
<td><div class="order-actions"><a href="?view=<?=$r['id']?>" title="View and edit">&#9673;</a><?php rental_action($r['id'],'approved','&#10003;','Approve');rental_action($r['id'],'rejected','&times;','Reject');rental_action($r['id'],'collected','&#8593;','Collected');rental_action($r['id'],'returned','&#8617;','Returned');rental_action($r['id'],'delete','&#128465;','Delete',true);?></div></td></tr><?php endforeach;?>
</tbody></table></div></section></main>
<div class="order-drawer <?=$selected?'open':''?>" id="rentalDrawer"><a class="drawer-backdrop" href="rental-orders.php"></a><section><header><div><small><?=hs_e($selected['reference']??'New transaction')?></small><h2><?=$selected?'Rental details':'Add rental'?></h2></div><a href="rental-orders.php">&times;</a></header>
<form method="post" class="order-form"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="rental_save"><input type="hidden" name="id" value="<?=(int)($selected['id']??0)?>">
<div class="form-row"><label>Customer<input name="customer_name" value="<?=hs_e($selected['customer_name']??'')?>" required></label><label>Phone<input name="phone" value="<?=hs_e($selected['phone']??'')?>" required></label></div>
<label>Email<input type="email" name="email" value="<?=hs_e($selected['email']??'')?>"></label><div class="form-row"><label>Accessory<select name="item_id"><?php foreach($items as $item):?><option value="<?=$item['id']?>" <?=($selected['item_id']??0)==$item['id']?'selected':''?>><?=hs_e($item['name'])?></option><?php endforeach;?></select></label><label>Quantity<input type="number" name="quantity" min="1" value="<?=(int)($selected['quantity']??1)?>"></label></div>
<div class="form-row three"><label>Booking date<input type="date" name="booking_date" value="<?=hs_e($selected['booking_date']??date('Y-m-d'))?>"></label><label>Rent from<input type="date" name="start_date" value="<?=hs_e($selected['start_date']??'')?>"></label><label>Return by<input type="date" name="end_date" value="<?=hs_e($selected['end_date']??'')?>"></label></div>
<div class="form-row"><label>Total &#8377;<input type="number" step=".01" min="0" name="amount" value="<?=hs_e($selected['amount']??'')?>"></label><label>Status<select name="status"><?php foreach($statuses as $key=>$label):?><option value="<?=$key?>" <?=($selected['status']??'wait_for_approval')===$key?'selected':''?>><?=hs_e($label)?></option><?php endforeach;?></select></label></div>
<div class="form-row"><label>Payment status<select name="payment_status"><?php foreach($payments as $key=>$label):?><option value="<?=$key?>" <?=($selected['payment_status']??'unpaid')===$key?'selected':''?>><?=hs_e($label)?></option><?php endforeach;?></select></label><label>Payment method<select name="payment_method"><option value="">Select payment method</option><?php foreach($paymentMethods as $method):?><option value="<?=hs_e($method)?>" <?=($selected['payment_method']??'')===$method?'selected':''?>><?=hs_e($method)?></option><?php endforeach;?><?php if(!empty($selected['payment_method']) && !in_array($selected['payment_method'], $paymentMethods, true)):?><option value="<?=hs_e($selected['payment_method'])?>" selected><?=hs_e($selected['payment_method'])?></option><?php endif;?></select></label></div>
<label>Receipt / payment reference<input name="payment_reference" value="<?=hs_e($selected['payment_reference']??'')?>"></label><label>Customer's note<textarea name="customer_note" rows="4"><?=hs_e($selected['customer_note']??'')?></textarea></label><label>Private admin note<textarea name="notes" rows="4"><?=hs_e($selected['notes']??'')?></textarea></label>
<?php if($selected&&$selected['source']):?><div class="source-box"><strong>Lead source</strong><span><?=hs_e($selected['source'])?></span></div><?php endif;?><button>Save rental order</button></form></section></div>
<script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));document.querySelector('[data-new-rental]')?.addEventListener('click',()=>document.querySelector('#rentalDrawer').classList.add('open'));</script></body></html>
<?php function rental_action(int $id,string $next,string $icon,string $title,bool $confirm=false):void{?><form method="post" <?=$confirm?'onsubmit="return confirm(\'Delete this rental order?\')"':''?>><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="rental_action"><input type="hidden" name="id" value="<?=$id?>"><input type="hidden" name="next_status" value="<?=hs_e($next)?>"><button class="<?=$next==='delete'?'danger':''?>" title="<?=hs_e($title)?>"><?=$icon?></button></form><?php }
