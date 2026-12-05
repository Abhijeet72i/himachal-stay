<?php
declare(strict_types=1);

$script=str_replace('\\','/',(string)($_SERVER['SCRIPT_FILENAME']??''));
if($script!=='C:/xampp/htdocs/control-center/index.php'){
    return;
}
if(session_status()!==PHP_SESSION_ACTIVE){
    session_name('hs_admin_session');
    session_start();
}
if(empty($_SESSION['hs_admin_id'])){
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
