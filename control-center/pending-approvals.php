<?php
declare(strict_types=1);
require_once __DIR__.'/../app/bootstrap.php';
$pdo=hs_db();$admin=hs_require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
    hs_check_csrf();
    $kind=($_POST['kind']??'booking')==='rental'?'rental':'booking';
    $id=(int)($_POST['id']??0);
    $decision=(string)($_POST['decision']??'');
    $table=$kind==='rental'?'rentals':'bookings';
    $status=$decision==='approve'?'approved':($decision==='reject'?'rejected':'wait_for_approval');
    if($id>0)$pdo->prepare("UPDATE $table SET status=? WHERE id=? AND status='wait_for_approval'")->execute([$status,$id]);
    $_SESSION['hs_approval_flash']=ucfirst($kind).' request '.($decision==='approve'?'approved':'rejected').'.';
    header('Location: pending-approvals.php');exit;
}
$bookings=$pdo->query("SELECT id,reference,customer_name,email,phone,order_title,booking_type,created_at FROM bookings WHERE deleted_at IS NULL AND status='wait_for_approval' ORDER BY created_at DESC")->fetchAll();
$rentals=$pdo->query("SELECT r.id,r.reference,r.customer_name,r.email,r.phone,i.name order_title,'Rental' booking_type,r.created_at FROM rentals r JOIN rental_items i ON i.id=r.item_id WHERE r.deleted_at IS NULL AND r.status='wait_for_approval' ORDER BY r.created_at DESC")->fetchAll();
$items=[];
foreach($bookings as $row){$row['kind']='booking';$items[]=$row;}
foreach($rentals as $row){$row['kind']='rental';$items[]=$row;}
usort($items,fn($a,$b)=>strcmp($b['created_at'],$a['created_at']));
$flash=$_SESSION['hs_approval_flash']??'';unset($_SESSION['hs_approval_flash']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Pending Approvals | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"></head>
<body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a><nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><a href="orders.php">Booking Orders</a><a href="rental-orders.php">Rental Orders</a><a class="active" href="pending-approvals.php">Pending Approvals</a><a href="earnings.php">Earnings & Reports</a><a href="admin-profile.php">Admin Details</a></nav><div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main"><header class="admin-header"><button class="menu-toggle">☰</button><div><h1>Waiting for approval</h1><p>Review tour, hotel, taxi, experience, and rental requests together.</p></div><a class="site-link" href="unified-dashboard.php">Back to overview</a></header>
<?php if($flash):?><div class="alert success"><?=hs_e($flash)?></div><?php endif;?>
<section class="stat-grid"><article><small>Total waiting</small><strong><?=count($items)?></strong></article><article><small>Booking requests</small><strong><?=count($bookings)?></strong><a href="orders.php?tab=wait_for_approval">Open bookings →</a></article><article><small>Rental requests</small><strong><?=count($rentals)?></strong><a href="rental-orders.php?tab=wait_for_approval">Open rentals →</a></article></section>
<section class="panel"><div class="panel-head"><div><h2>Approval queue</h2><p>Approve or reject requests without leaving this page.</p></div></div><div class="table-wrap"><table><thead><tr><th>Reference</th><th>Customer</th><th>Request</th><th>Received</th><th>Actions</th></tr></thead><tbody><?php if(!$items):?><tr><td colspan="5" class="empty">Nothing is waiting for approval.</td></tr><?php endif;foreach($items as $row):$view=$row['kind']==='rental'?'rental-orders.php?view='.$row['id']:'orders.php?view='.$row['id'];?><tr><td><a href="<?=$view?>"><strong><?=hs_e($row['reference'])?></strong></a><small><?=hs_e(ucfirst($row['kind']))?></small></td><td><strong><?=hs_e($row['customer_name'])?></strong><small><?=hs_e($row['phone'])?> · <?=hs_e($row['email'])?></small></td><td><?=hs_e($row['order_title'])?><small><?=hs_e($row['booking_type'])?></small></td><td><?=hs_e(date('d M Y, h:i A',strtotime($row['created_at'])))?></td><td><div class="approval-actions"><a href="<?=$view?>">View</a><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="kind" value="<?=$row['kind']?>"><input type="hidden" name="id" value="<?=$row['id']?>"><button name="decision" value="approve">Approve</button><button class="reject" name="decision" value="reject">Reject</button></form></div></td></tr><?php endforeach;?></tbody></table></div></section>
</main><script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script></body></html>
