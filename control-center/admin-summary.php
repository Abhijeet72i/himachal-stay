<?php
declare(strict_types=1);
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/earnings.php';
$admin=hs_admin();
if(!$admin)hs_json_response(['ok'=>false],401);
$summary=hs_earnings_summary(hs_db());
$photo=hs_setting('admin_photo_url');
if($photo==='')$photo='/api/customer-avatar.php?email='.rawurlencode($admin['email']);
hs_json_response(['ok'=>true,'admin'=>[
    'name'=>$admin['name'],'email'=>$admin['email'],'website'=>hs_setting('admin_website'),
    'photo'=>$photo,'earnings'=>$summary['total'],'month_earnings'=>$summary['this_month']
]]);
