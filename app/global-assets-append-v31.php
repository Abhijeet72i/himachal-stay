<?php
declare(strict_types=1);
require __DIR__.'/global-assets-append-v30.php';
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$isTour=$path==='/tour-details.php'||str_starts_with($path,'/tour/');
if($isTour):
?>
<link rel="stylesheet" href="/assets/css/tour-conversion-v1.css?v=20260706-01">
<script src="/assets/js/tour-conversion-v1.js?v=20260706-01"></script>
<?php endif;
