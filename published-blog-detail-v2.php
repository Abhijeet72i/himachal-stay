<?php
declare(strict_types=1);
require_once __DIR__ . '/app/published-content-library-v1.php';
$slug = trim((string)($_GET['slug'] ?? $_GET['post'] ?? ''));
$post = hs_find_published_content_v1('blog', $slug);
if (!$post) {
    http_response_code(404);
    $pageTitle = 'Travel guide not found';
    require __DIR__ . '/includes/header.php';
    echo '<main class="published-detail"><h1>Travel guide not found</h1><p><a href="/blog.php">Return to Travel Inspirations</a></p></main>';
    require __DIR__ . '/includes/footer.php';
    return;
}
$pageTitle = (string)$post['title'];
$activePage = 'blog';
$allPosts = hs_published_blogs_v1();
$others = array_values(array_filter($allPosts, static fn(array $item): bool => $item['slug'] !== $post['slug']));
$recent = array_slice($others, 0, 4);
$related = array_slice(array_values(array_filter($others, static function(array $item) use ($post): bool {
    return array_intersect((array)$item['categories'], (array)$post['categories']) !== [];
})), 0, 3);
if (count($related) < 3) $related = array_slice($others, 0, 3);
$categoryCounts = [];
foreach ($allPosts as $item) foreach ((array)$item['categories'] as $category) $categoryCounts[$category] = ($categoryCounts[$category] ?? 0) + 1;
arsort($categoryCounts);
$cover = hs_local_media_url_v1((string)$post['featured_image']);
$postUrl = '/blog/' . rawurlencode((string)$post['slug']) . '/';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/blog-detail-gofly-v2.css?v=20260705-01">
<section class="gf-blog-hero" style="background-image:url('<?php echo htmlspecialchars($cover, ENT_QUOTES); ?>')">
    <div class="gf-blog-hero-content"><p><a href="/">Home</a> · <a href="/blog.php">Travel Inspirations</a> · <?php echo htmlspecialchars((string)($post['categories'][0] ?? 'Himachal')); ?></p><h1><?php echo htmlspecialchars((string)$post['title']); ?></h1></div>
</section>
<main class="gf-blog-shell">
    <div class="gf-blog-grid">
        <article class="gf-blog-main">
            <div class="gf-blog-meta"><span><i class="fa-regular fa-calendar"></i><?php echo htmlspecialchars(date('d F Y', strtotime((string)$post['date']))); ?></span><span><i class="fa-regular fa-clock"></i><?php echo max(4, (int)ceil(str_word_count(strip_tags((string)$post['content_html'])) / 220)); ?> min read</span><span><i class="fa-solid fa-location-dot"></i><?php echo htmlspecialchars((string)($post['categories'][0] ?? 'Himachal Pradesh')); ?></span></div>
            <img class="gf-blog-cover" src="<?php echo htmlspecialchars($cover); ?>" alt="<?php echo htmlspecialchars((string)($post['featured_image_alt'] ?: $post['title'])); ?>">
            <div class="gf-blog-content"><?php echo hs_rewrite_published_html_v1((string)$post['content_html']); ?></div>
            <div class="gf-blog-tags"><div><strong>Tags:</strong><?php foreach(array_slice((array)$post['tags'],0,6) as $tag):?><a href="/blog.php?q=<?php echo rawurlencode($tag); ?>"><?php echo htmlspecialchars($tag); ?></a><?php endforeach;?></div><div><strong>Share:</strong><a href="https://wa.me/?text=<?php echo rawurlencode($post['title'].' http://localhost'.$postUrl); ?>" target="_blank">WhatsApp</a><a href="mailto:?subject=<?php echo rawurlencode($post['title']); ?>&body=<?php echo rawurlencode('http://localhost'.$postUrl); ?>">Email</a></div></div>
            <section class="gf-blog-author"><img src="/content-media/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay"><div><h3>Himachal Stay Travel Team</h3><p>Local Himachal guides, hotel support, private taxis and personalised itineraries from people who know the mountains.</p></div></section>
        </article>
        <aside class="gf-blog-side">
            <section class="gf-side-card"><h3>Search inspiration</h3><form class="gf-blog-search" action="/blog.php"><input name="q" placeholder="Search destinations…"><button aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button></form></section>
            <section class="gf-side-card"><h3>Recent guides</h3><div class="gf-recent"><?php foreach($recent as $item):?><a href="/blog/<?php echo rawurlencode($item['slug']); ?>/"><img src="<?php echo htmlspecialchars(hs_local_media_url_v1((string)$item['featured_image'])); ?>" alt=""><span><strong><?php echo htmlspecialchars($item['title']); ?></strong><small><?php echo date('d M Y',strtotime($item['date'])); ?></small></span></a><?php endforeach;?></div></section>
            <section class="gf-side-card"><h3>Categories</h3><div class="gf-categories"><?php foreach(array_slice($categoryCounts,0,8,true) as $name=>$count):?><a href="/blog.php?category=<?php echo rawurlencode($name); ?>"><span><?php echo htmlspecialchars($name); ?></span><b><?php echo $count; ?></b></a><?php endforeach;?></div></section>
            <section class="gf-blog-cta"><small>PLAN WITH A LOCAL</small><h3>Make this Himachal trip yours.</h3><p>Choose dates, budget and places—we will shape the route.</p><a href="/custom-himachal-itinerary">Build my itinerary →</a></section>
        </aside>
    </div>
    <section class="gf-related"><div class="gf-related-head"><div><small>KEEP EXPLORING</small><h2>Related inspirations</h2></div><a href="/blog.php">View all →</a></div><div class="gf-related-grid"><?php foreach($related as $item):?><article><a href="/blog/<?php echo rawurlencode($item['slug']); ?>/"><img src="<?php echo htmlspecialchars(hs_local_media_url_v1((string)$item['featured_image'])); ?>" alt=""></a><div><small><?php echo htmlspecialchars((string)($item['categories'][0]??'Travel')); ?></small><h3><a href="/blog/<?php echo rawurlencode($item['slug']); ?>/"><?php echo htmlspecialchars($item['title']); ?></a></h3></div></article><?php endforeach;?></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

