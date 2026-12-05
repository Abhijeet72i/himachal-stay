<?php
declare(strict_types=1);
require_once __DIR__ . '/app/published-content-library-v1.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$post = hs_find_published_content_v1('blog', $slug);
if (!$post) {
    http_response_code(404);
    $pageTitle = 'Travel guide not found';
    require __DIR__ . '/includes/header.php';
    echo '<main class="published-detail"><h1>Travel guide not found</h1><p><a href="/blog.php">Return to the travel blog</a></p></main>';
    require __DIR__ . '/includes/footer.php';
    return;
}
$pageTitle = (string)$post['title'];
$activePage = 'blog';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/published-content-v1.css?v=20260705-1">
<main class="published-detail">
    <p><a href="/">Home</a> / <a href="/blog.php">Blog</a></p>
    <h1><?php echo htmlspecialchars((string)$post['title']); ?></h1>
    <div class="published-meta"><span><?php echo htmlspecialchars(date('d F Y', strtotime((string)$post['date']))); ?></span><span><?php echo htmlspecialchars(implode(' · ', (array)$post['categories'])); ?></span></div>
    <img class="published-detail-cover" src="<?php echo htmlspecialchars(hs_local_media_url_v1((string)$post['featured_image'])); ?>" alt="<?php echo htmlspecialchars((string)($post['featured_image_alt'] ?: $post['title'])); ?>">
    <article class="published-article"><?php echo hs_rewrite_published_html_v1((string)$post['content_html']); ?></article>
    <aside class="published-plan-cta"><div><h2>Turn this idea into your Himachal trip</h2><p>Build a personalised itinerary or speak directly with a local tour expert.</p></div><a class="published-cta" href="/custom-himachal-itinerary">Plan my trip</a></aside>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

