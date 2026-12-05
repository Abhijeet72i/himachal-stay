<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$pdo = hs_db();
$admin = hs_require_admin();

$stats = [
    'leads' => (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status='new'")->fetchColumn(),
    'tours' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE deleted_at IS NULL AND LOWER(booking_type) LIKE '%tour%' AND status NOT IN ('completed','rejected','cancel','cancelled')")->fetchColumn(),
    'hotels' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE deleted_at IS NULL AND LOWER(booking_type) LIKE '%hotel%' AND status NOT IN ('completed','rejected','cancel','cancelled')")->fetchColumn(),
    'taxis' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE deleted_at IS NULL AND (LOWER(booking_type) LIKE '%taxi%' OR LOWER(booking_type) LIKE '%cab%') AND status NOT IN ('completed','rejected','cancel','cancelled')")->fetchColumn(),
    'rentals' => (int)$pdo->query("SELECT COUNT(*) FROM rentals WHERE deleted_at IS NULL AND status IN ('enquiry','wait_for_approval','approved','reserved','collected')")->fetchColumn(),
    'plans' => (int)$pdo->query("SELECT COUNT(*) FROM tour_plans WHERE status IN ('draft','sent','approved')")->fetchColumn(),
];
$failed = (int)$pdo->query("SELECT COUNT(*) FROM integration_queue WHERE status='failed'")->fetchColumn();
$recentLeads = $pdo->query("SELECT * FROM leads ORDER BY id DESC LIMIT 6")->fetchAll();
$recentOrders = $pdo->query("
    (SELECT id,reference,customer_name,phone,order_title AS item_name,booking_type AS service,
        status,payment_status,created_at,'booking' AS order_kind
     FROM bookings WHERE deleted_at IS NULL)
    UNION ALL
    (SELECT r.id,r.reference,r.customer_name,r.phone,i.name AS item_name,'Rental' AS service,
        r.status,r.payment_status,r.created_at,'rental' AS order_kind
     FROM rentals r JOIN rental_items i ON i.id=r.item_id WHERE r.deleted_at IS NULL)
    ORDER BY created_at DESC LIMIT 8
")->fetchAll();
$waiting = (int)$pdo->query("SELECT
    (SELECT COUNT(*) FROM bookings WHERE deleted_at IS NULL AND status='wait_for_approval')+
    (SELECT COUNT(*) FROM rentals WHERE deleted_at IS NULL AND status='wait_for_approval')
")->fetchColumn();
$paid = (float)$pdo->query("SELECT
    COALESCE((SELECT SUM(amount) FROM bookings WHERE deleted_at IS NULL AND payment_status IN ('online_paid','paid')),0)+
    COALESCE((SELECT SUM(amount) FROM rentals WHERE deleted_at IS NULL AND payment_status IN ('online_paid','paid')),0)
")->fetchColumn();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive"><title>Overview | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="assets/unified-dashboard.css"><link rel="stylesheet" href="/assets/css/admin-brevo-theme-v1.css?v=20260719-fix1"></head>
<body class="admin-page"><aside class="sidebar">
<a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
<nav>
<a class="active" href="unified-dashboard.php">Overview</a>
<a href="index.php?page=leads">Leads</a>
<span class="nav-label">Orders</span>
<a href="orders.php">Tour Bookings</a>
<a href="hotel-orders.php">Hotel Bookings</a>
<a href="taxi-orders.php">Taxi Bookings</a>
<a href="rental-orders.php">Rental Accessories</a>
<span class="nav-label">Management</span>
<a href="index.php?page=planner">Tour Planner</a>
<a href="gallery.php">Gallery</a><a class="sub-link" href="image-manager.php">Image Manager</a>
<a href="conversations.php">Conversations</a>
<a href="index.php?page=integrations">Integrations</a>
</nav>
<div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main unified-main">
<header class="admin-header"><button class="menu-toggle" type="button">Menu</button><div><h1>Good day, Vikesh</h1><p><?=date('l, d F Y')?> &middot; Everything in one place</p></div><a class="site-link" href="../" target="_blank">View website &nearr;</a></header>

<section class="unified-stats">
<?php dashboard_card('New leads',$stats['leads'],'index.php?page=leads','Open inbox','lead'); ?>
<?php dashboard_card('Tour orders',$stats['tours'],'orders.php','Track tours','tour'); ?>
<?php dashboard_card('Hotel bookings',$stats['hotels'],'hotel-orders.php','Track hotels','hotel'); ?>
<?php dashboard_card('Taxi bookings',$stats['taxis'],'taxi-orders.php','Track taxis','taxi'); ?>
<?php dashboard_card('Rental orders',$stats['rentals'],'rental-orders.php','Track rentals','rental'); ?>
<?php dashboard_card('Tour plans',$stats['plans'],'index.php?page=planner','Plan trips','plan'); ?>
</section>

<section class="pulse-row">
<article><span>W</span><div><small>Waiting for approval</small><strong><?=$waiting?></strong></div></article>
<article><span>&#8377;</span><div><small>Recorded online payments</small><strong>&#8377;<?=number_format($paid,2)?></strong></div></article>
<article class="<?=$failed ? 'attention' : ''?>"><span>!</span><div><small>Integration deliveries needing attention</small><strong><?=$failed?></strong></div><a href="index.php?page=integrations">Review</a></article>
</section>

<div class="dashboard-columns">
<section class="panel operations-panel"><div class="panel-head"><div><h2>Recent transactions</h2><p>Tour, hotel, taxi, and rental activity.</p></div><a href="orders.php">View bookings</a></div>
<div class="table-wrap"><table><thead><tr><th>Order</th><th>Customer</th><th>Service</th><th>Payment</th><th>Status</th></tr></thead><tbody>
<?php if(!$recentOrders):?><tr><td colspan="5" class="empty">No transaction orders yet.</td></tr><?php endif;?>
<?php foreach($recentOrders as $order):
    $serviceLower = strtolower((string)$order['service']);
    if ($order['order_kind'] === 'rental') {
        $href = 'rental-orders.php?view=' . $order['id'];
    } elseif (str_contains($serviceLower, 'hotel')) {
        $href = 'hotel-orders.php?view=' . $order['id'];
    } elseif (str_contains($serviceLower, 'taxi') || str_contains($serviceLower, 'cab')) {
        $href = 'taxi-orders.php?view=' . $order['id'];
    } else {
        $href = 'orders.php?view=' . $order['id'];
    }
?>
<tr><td><a href="<?=$href?>"><strong><?=hs_e($order['reference'])?></strong></a><small><?=hs_e($order['item_name'])?></small></td><td><?=hs_e($order['customer_name'])?><small><?=hs_e($order['phone'])?></small></td><td><span class="service-pill"><?=hs_e($order['service'])?></span></td><td><span class="badge <?=hs_e($order['payment_status'])?>"><?=hs_e(str_replace('_',' ',$order['payment_status']))?></span></td><td><span class="badge <?=hs_e($order['status'])?>"><?=hs_e(str_replace('_',' ',$order['status']))?></span></td></tr>
<?php endforeach;?></tbody></table></div></section>

<section class="panel leads-panel"><div class="panel-head"><div><h2>Latest enquiries</h2><p>Newest customer requests.</p></div><a href="index.php?page=leads">View all</a></div>
<?php if(!$recentLeads):?><p class="empty">No enquiries yet.</p><?php endif;?>
<?php foreach($recentLeads as $lead):?><article><div class="lead-avatar"><?=hs_e(strtoupper(substr($lead['name'],0,1)))?></div><div><strong><?=hs_e($lead['name'])?></strong><small><?=hs_e($lead['service'])?><?= $lead['destination'] ? ' &middot; '.hs_e($lead['destination']) : ''?></small></div><span class="badge <?=hs_e($lead['status'])?>"><?=hs_e($lead['status'])?></span></article><?php endforeach;?>
</section></div>

<section class="quick-actions"><div><h2>Quick actions</h2><p>Create or review operational records.</p></div><a href="orders.php">+ New booking</a><a href="rental-orders.php">+ New rental</a><a href="../book-online.php?service=hotel" target="_blank">Open booking form &nearr;</a></section>
</main><script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script></body></html>
<?php
function dashboard_card(string $label,int $count,string $url,string $action,string $kind):void{?>
<article class="stat-card <?=$kind?>"><div class="stat-icon"><?=match($kind){'lead'=>'L','tour'=>'T','hotel'=>'H','taxi'=>'C','rental'=>'R',default=>'P'}?></div><div><small><?=hs_e($label)?></small><strong><?=$count?></strong><a href="<?=hs_e($url)?>"><?=hs_e($action)?> &rarr;</a></div></article>
<?php }
