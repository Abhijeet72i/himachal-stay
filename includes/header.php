
<?php
require_once __DIR__ . '/../config.php';

$pageTitle = $pageTitle ?? SITE_NAME;
$activePage = $activePage ?? '';

// Automatically detect project base URL.
// Works for localhost/staging2/ and its root-level PHP pages.
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = rtrim(dirname($scriptPath), '/');

if ($basePath === '.' || $basePath === '/') {
    $basePath = '';
}

$assetBase = $basePath . '/assets';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description"
          content="Himachal Stay tour packages, rooms, hotels and travel services in Himachal Pradesh.">

    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Courgette&family=Poppins:wght@400;500;600;700;800;900&display=swap"
          rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Swiper -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
          rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css"
          rel="stylesheet">

    <!-- Leaflet -->
    <link href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          rel="stylesheet">

    <!-- Main Website CSS -->
    <link rel="stylesheet"
          href="<?php echo htmlspecialchars($assetBase . '/css/style.css?v=20261205-01', ENT_QUOTES, 'UTF-8'); ?>">

</head>

<body>

    <?php require __DIR__ . '/navbar.php'; ?>

    <main>
