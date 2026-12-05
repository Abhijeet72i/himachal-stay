<?php
declare(strict_types=1);

$isControlIndex = isset($_SERVER['SCRIPT_FILENAME'])
    && str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']) === 'C:/xampp/htdocs/control-center/index.php';

if ($isControlIndex && ($_GET['page'] ?? '') === 'bookings') {
    require __DIR__ . '/orders.php';
    exit;
}
