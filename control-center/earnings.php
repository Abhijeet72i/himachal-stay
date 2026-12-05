<?php
declare(strict_types=1);
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/earnings.php';
$pdo=hs_db();$admin=hs_require_admin();
$period=(string)($_GET['period']??'month');
if(!in_array($period,['week','month','6months','year'],true))$period='month';
$summary=hs_earnings_summary($pdo);$report=hs_earnings_report($pdo,$period);
$union=hs_earnings_union();
$recent=$pdo->query("SELECT * FROM ($union) earnings ORDER BY paid_at DESC LIMIT 15")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Earnings Reports | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="assets/profile-earnings.css"></head>
<body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
<nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><a href="orders.php">Booking Orders</a><a href="rental-orders.php">Rental Orders</a><a class="active" href="earnings.php">Earnings & Reports</a><a href="admin-profile.php">Admin Details</a><a href="index.php?page=integrations">Integrations</a></nav>
<div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main"><header class="admin-header"><button class="menu-toggle">☰</button><div><h1>Earnings & reports</h1><p>Revenue recorded from booking and rental payments.</p></div><a class="site-link" href="../" target="_blank">View website ↗</a></header>
<section class="earning-stats"><article><small>Total earnings</small><strong>₹<?=number_format($summary['total'],2)?></strong></article><article><small>This month</small><strong>₹<?=number_format($summary['this_month'],2)?></strong></article><article><small>Paid transactions</small><strong><?=$summary['transactions']?></strong></article><article><small>Average payment</small><strong>₹<?=number_format($summary['average'],2)?></strong></article></section>
<section class="panel earnings-chart-panel"><div class="panel-head"><div><h2>Revenue performance</h2><p>Amounts include full payments and recorded advances.</p></div><nav class="report-tabs"><?php foreach(['week'=>'Weekly','month'=>'Monthly','6months'=>'6 Months','year'=>'Yearly'] as $key=>$label):?><a class="<?=$period===$key?'active':''?>" href="?period=<?=$key?>"><?=$label?></a><?php endforeach;?></nav></div><div class="chart-wrap"><canvas id="earningsChart" height="320"></canvas><div class="chart-empty" hidden>No paid transactions in this period.</div></div></section>
<section class="panel"><div class="panel-head"><div><h2>Recent recorded payments</h2><p>Latest booking and rental revenue.</p></div></div><div class="table-wrap"><table><thead><tr><th>Date</th><th>Reference</th><th>Customer</th><th>Service</th><th>Status</th><th>Revenue</th></tr></thead><tbody><?php if(!$recent):?><tr><td colspan="6" class="empty">No payments recorded yet.</td></tr><?php endif;foreach($recent as $row):?><tr><td><?=hs_e(date('d M Y',strtotime($row['paid_at'])))?></td><td><strong><?=hs_e($row['reference'])?></strong><small><?=hs_e($row['source'])?></small></td><td><?=hs_e($row['customer_name'])?></td><td><?=hs_e($row['service'])?></td><td><span class="badge <?=hs_e($row['payment_status'])?>"><?=hs_e(str_replace('_',' ',$row['payment_status']))?></span></td><td><strong>₹<?=number_format((float)$row['revenue'],2)?></strong></td></tr><?php endforeach;?></tbody></table></div></section>
</main><script>window.HS_EARNINGS_DATA=<?=json_encode($report,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)?>;document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script><script src="assets/earnings-chart.js"></script></body></html>
