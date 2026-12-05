<?php
declare(strict_types=1);
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/earnings.php';
$pdo=hs_db();$admin=hs_require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
    hs_check_csrf();
    $name=trim((string)($_POST['name']??''));
    $email=strtolower(trim((string)($_POST['email']??'')));
    $website=trim((string)($_POST['website']??''));
    $photo=trim((string)($_POST['photo_url']??''));
    try{
        if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new RuntimeException('Enter a valid name and email.');
        if($website!==''&&!filter_var($website,FILTER_VALIDATE_URL))throw new RuntimeException('Enter a valid website URL.');
        if($photo!==''&&!filter_var($photo,FILTER_VALIDATE_URL))throw new RuntimeException('Enter a valid photo URL.');
        $pdo->prepare('UPDATE admins SET name=?,email=? WHERE id=?')->execute([$name,$email,$admin['id']]);
        hs_set_setting('admin_website',$website);hs_set_setting('admin_photo_url',$photo);
        $_SESSION['hs_profile_flash']='Admin details updated.';
        header('Location: admin-profile.php');exit;
    }catch(Throwable $e){$error=$e->getMessage();}
}
$admin=hs_require_admin();$summary=hs_earnings_summary($pdo);
$photo=hs_setting('admin_photo_url')?:('/api/customer-avatar.php?email='.rawurlencode($admin['email']));
$flash=$_SESSION['hs_profile_flash']??'';unset($_SESSION['hs_profile_flash']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Admin Profile | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="assets/profile-earnings.css"></head>
<body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
<nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><a href="orders.php">Booking Orders</a><a href="rental-orders.php">Rental Orders</a><a href="earnings.php">Earnings & Reports</a><a class="active" href="admin-profile.php">Admin Details</a><a href="index.php?page=integrations">Integrations</a></nav>
<div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside>
<main class="admin-main"><header class="admin-header"><button class="menu-toggle">☰</button><div><h1>Admin details</h1><p>Owner profile and account information.</p></div><a class="site-link" href="../" target="_blank">View website ↗</a></header>
<?php if($flash):?><div class="alert success"><?=hs_e($flash)?></div><?php endif;if(!empty($error)):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?>
<div class="profile-layout"><section class="profile-card panel"><img src="<?=hs_e($photo)?>" alt="<?=hs_e($admin['name'])?>"><h2><?=hs_e($admin['name'])?></h2><a href="mailto:<?=hs_e($admin['email'])?>"><?=hs_e($admin['email'])?></a><a href="<?=hs_e(hs_setting('admin_website'))?>" target="_blank"><?=hs_e(hs_setting('admin_website'))?></a>
<div class="profile-earning"><small>Total recorded earnings</small><strong>₹<?=number_format($summary['total'],2)?></strong><span>This month: ₹<?=number_format($summary['this_month'],2)?></span></div><a class="profile-report-link" href="earnings.php">Open earnings report →</a></section>
<section class="panel profile-form"><h2>Edit profile</h2><p>Use a direct HTTPS image URL, or leave it empty to use the email’s Gravatar profile.</p><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><label>Name<input name="name" value="<?=hs_e($admin['name'])?>" required></label><label>Admin email<input type="email" name="email" value="<?=hs_e($admin['email'])?>" required></label><label>Website<input type="url" name="website" value="<?=hs_e(hs_setting('admin_website'))?>"></label><label>Photo URL<input type="url" name="photo_url" value="<?=hs_e(hs_setting('admin_photo_url'))?>" placeholder="Leave empty for Gravatar"></label><button>Save admin details</button></form></section></div>
</main><script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script></body></html>
