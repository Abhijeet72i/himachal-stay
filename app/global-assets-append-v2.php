<?php
declare(strict_types=1);
$script=str_replace('\\','/',(string)($_SERVER['SCRIPT_FILENAME']??''));
$uri=(string)($_SERVER['REQUEST_URI']??'');
if(PHP_SAPI==='cli'||str_contains($script,'/api/')||str_contains($script,'/app/')||str_contains($uri,'/api/'))return;

$isReceipt=(
    str_contains($script,'/control-center/orders.php')
    || str_contains($script,'/control-center/rental-orders.php')
    || str_contains($script,'/control-center/transaction-receipt.php')
) && (isset($_GET['view'])||isset($_GET['id']));

if($isReceipt){?>
<link rel="stylesheet" href="/assets/css/advance-payment-options.css?v=20260704-01">
<script src="/assets/js/advance-payment-options.js?v=20260704-01"></script>
<?php return;}

if(str_contains($script,'/control-center/')||str_contains($uri,'/control-center/'))return;
?>
<link rel="stylesheet" href="/assets/css/search-booking-integration.css?v=20260703-01">
<script src="/assets/js/search-booking-integration.js?v=20260703-01"></script>
