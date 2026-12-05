<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/wp-cms-connector-v1.php';

$admin = hs_require_admin();
$wpAdminUrl = hs_wp_cms_admin_url_v1();
if (isset($_GET['go']) && $_GET['go'] === 'wp') {
    header('Location: ' . $wpAdminUrl, true, 302);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>WordPress CMS | Himachal Stay</title>
    <link rel="stylesheet" href="assets/admin.css">
    <link rel="stylesheet" href="/assets/css/admin-clean-ui.css">
    <style>
        body{background:#f3f7f4;color:#08251c}.wp-cms-bridge{min-height:100vh;display:grid;place-items:center;padding:30px}.wp-cms-card{max-width:780px;background:#fff;border:1px solid #dce7df;border-radius:28px;padding:34px;box-shadow:0 24px 60px rgba(8,37,28,.08)}.wp-cms-card small{display:inline-flex;background:#d7ff47;border-radius:999px;padding:8px 14px;font-weight:900;color:#0f3d2b}.wp-cms-card h1{font-size:42px;line-height:1.05;margin:20px 0 12px}.wp-cms-card p{font-size:17px;color:#5b6d64}.wp-cms-actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:24px}.wp-cms-actions a{border-radius:999px;padding:14px 20px;font-weight:900;text-decoration:none}.wp-cms-primary{background:#2884f6;color:#fff}.wp-cms-secondary{border:1px solid #cddbd3;color:#0f3d2b}.wp-cms-list{margin:22px 0 0;padding-left:20px;color:#33483f}.wp-cms-list li{margin:8px 0}
    </style>
</head>
<body>
<main class="wp-cms-bridge">
    <section class="wp-cms-card">
        <small>CMS moved to WordPress</small>
        <h1>Use WordPress to manage blogs, glossary and web stories.</h1>
        <p>Your Himachal Stay control center is now reserved for leads, bookings, rentals, earnings, notifications and integrations. Public content is pulled from WordPress through the REST API while the website keeps its custom design.</p>
        <ul class="wp-cms-list">
            <li>Blogs: create/edit in WordPress Posts.</li>
            <li>Glossary: create/edit in the WordPress Glossary post type.</li>
            <li>Web Stories: create/edit with the WordPress Web Stories plugin/post type.</li>
        </ul>
        <div class="wp-cms-actions">
            <a class="wp-cms-primary" href="content-cms.php?go=wp">Open WordPress CMS ↗</a>
            <a class="wp-cms-secondary" href="unified-dashboard.php">Back to admin panel</a>
        </div>
    </section>
</main>
</body>
</html>