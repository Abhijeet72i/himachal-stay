<?php
declare(strict_types=1);

$script=str_replace('\\','/',(string)($_SERVER['SCRIPT_FILENAME']??''));
if(session_status()!==PHP_SESSION_ACTIVE){
    session_name('hs_admin_session');
    session_start();
}

if($script==='C:/xampp/htdocs/control-center/orders.php' && (!empty($_GET['view'])||!empty($_GET['id']))){
    $_GET['kind']='booking';
    $_GET['id']=(int)($_GET['view']??$_GET['id']);
    require __DIR__.'/transaction-receipt.php';
    exit;
}
if($script==='C:/xampp/htdocs/control-center/rental-orders.php' && (!empty($_GET['view'])||!empty($_GET['id']))){
    $_GET['kind']='rental';
    $_GET['id']=(int)($_GET['view']??$_GET['id']);
    require __DIR__.'/transaction-receipt.php';
    exit;
}
if($script!=='C:/xampp/htdocs/control-center/index.php' || empty($_SESSION['hs_admin_id'])){
    return;
}
$page=(string)($_GET['page']??'dashboard');
if($page===''||$page==='dashboard'){
    require __DIR__.'/unified-dashboard.php';
    exit;
}
if($page==='bookings'){
    require __DIR__.'/orders.php';
    exit;
}
if($page==='rentals'){
    require __DIR__.'/rental-orders.php';
    exit;
}
