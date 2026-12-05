<?php
declare(strict_types=1);
require __DIR__.'/global-assets-append-v31.php';
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
if($path==='/tour-details.php'||str_starts_with($path,'/tour/')):
?>
<script src="/assets/js/tour-experience-live-v1.js?v=20260706-01"></script>
<?php endif;
