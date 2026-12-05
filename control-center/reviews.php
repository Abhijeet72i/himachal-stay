<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/tour-review-schema-v2.php';
$pdo=hs_db();$admin=hs_require_admin();hs_ensure_tour_review_schema($pdo);
$status=in_array($_GET['status']??'', ['pending','approved','rejected'],true)?$_GET['status']:'';
if($_SERVER['REQUEST_METHOD']==='POST'){
    hs_check_csrf();$id=(int)($_POST['id']??0);$decision=(string)($_POST['decision']??'');
    $newStatus=$decision==='approve'?'approved':($decision==='reject'?'rejected':null);
    if($id>0&&$newStatus){
        $stmt=$pdo->prepare('UPDATE tour_reviews SET status=?,reviewed_by=?,reviewed_at=NOW() WHERE id=?');
        $stmt->execute([$newStatus,$admin['id'],$id]);
        $_SESSION['hs_review_flash']='Review '.($newStatus==='approved'?'approved and published.':'rejected.');}
    header('Location: reviews.php'.($status?'?status='.$status:''));exit;
}
$where=$status?'WHERE status=?':'';$stmt=$pdo->prepare("SELECT * FROM tour_reviews $where ORDER BY created_at DESC LIMIT 500");$stmt->execute($status?[$status]:[]);$reviews=$stmt->fetchAll();
$counts=[];foreach(['pending','approved','rejected'] as $state){$s=$pdo->prepare('SELECT COUNT(*) FROM tour_reviews WHERE status=?');$s->execute([$state]);$counts[$state]=(int)$s->fetchColumn();}
$flash=$_SESSION['hs_review_flash']??'';unset($_SESSION['hs_review_flash']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Customer Reviews | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/admin-reviews-v2.css"></head>
<body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a><nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><a href="orders.php">Booking Orders</a><a href="rental-orders.php">Rental Orders</a><a href="pending-approvals.php">Pending Approvals</a><a class="active" href="reviews.php">Customer Reviews</a><a href="earnings.php">Earnings & Reports</a><a href="admin-profile.php">Admin Details</a></nav><div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main"><header class="admin-header"><button class="menu-toggle">☰</button><div><h1>Customer reviews</h1><p>Approve customer ratings before they appear on tour pages.</p></div><a class="site-link" href="/tours.php">View tours</a></header>
<?php if($flash):?><div class="alert success"><?=hs_e($flash)?></div><?php endif;?>
<section class="stat-grid"><article><small>Pending</small><strong><?=$counts['pending']?></strong></article><article><small>Approved</small><strong><?=$counts['approved']?></strong></article><article><small>Rejected</small><strong><?=$counts['rejected']?></strong></article></section>
<nav class="review-tabs"><a class="<?=$status===''?'active':''?>" href="reviews.php">All</a><?php foreach(['pending','approved','rejected'] as $state):?><a class="<?=$status===$state?'active':''?>" href="?status=<?=$state?>"><?=ucfirst($state)?> <span><?=$counts[$state]?></span></a><?php endforeach;?></nav>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Customer</th><th>Tour</th><th>Ratings</th><th>Review</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php if(!$reviews):?><tr><td class="empty" colspan="6">No reviews in this section.</td></tr><?php endif;foreach($reviews as $review):?><tr><td><strong><?=hs_e($review['customer_name'])?></strong><small><?=hs_e($review['email'])?></small><small><?=hs_e($review['created_at'])?></small></td><td><a href="/tour-details.php?tour=<?=rawurlencode($review['tour_slug'])?>"><?=hs_e($review['tour_title'])?></a></td><td><strong>★ <?=$review['overall_rating']?>/5</strong><small>Transport <?=$review['transport_rating']?> · Food <?=$review['food_rating']?></small><small>Hospitality <?=$review['hospitality_rating']?> · Destination <?=$review['destination_rating']?></small></td><td><?=nl2br(hs_e($review['review_text']))?></td><td><span class="badge <?=hs_e($review['status'])?>"><?=hs_e($review['status'])?></span></td><td><?php if($review['status']==='pending'):?><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="id" value="<?=$review['id']?>"><button name="decision" value="approve">Approve</button><button class="reject" name="decision" value="reject">Reject</button></form><?php else:?><small>Reviewed <?=hs_e($review['reviewed_at'])?></small><?php endif;?></td></tr><?php endforeach;?>
</tbody></table></div></section></main><script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script></body></html>
