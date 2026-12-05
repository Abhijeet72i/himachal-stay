<?php
declare(strict_types=1);
require_once __DIR__ . '/app/published-content-library-v1.php';
$pageTitle = 'Himachal Travel Web Stories';
$activePage = 'resources';
$stories = hs_published_stories_v1();
$selected = trim((string)($_GET['category'] ?? 'All'));
$filters = ['All', 'Must-Visit Places', 'Unique Stays', 'Food & Culture', 'Romantic Escapes', 'Adventure', 'Seasonal Picks'];
if ($selected !== 'All') {
    $stories = array_values(array_filter($stories, static fn(array $story): bool => hs_story_category_v1($story) === $selected));
}
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/published-content-v1.css?v=20260705-1">
<section class="inner-hero blog-page-hero"><div class="inner-hero-content"><h1>Travel Web Stories</h1><p><a href="/">Home</a> <span>•</span> Tap through Himachal</p></div></section>
<main class="published-content-shell">
    <div class="published-toolbar"><div><h2>Story-driven travel inspiration</h2><p><?php echo count($stories); ?> published stories from Himachal Stay.</p></div></div>
    <nav class="published-pagination" aria-label="Story categories">
        <?php foreach ($filters as $filter): ?><a class="<?php echo $selected === $filter ? 'active' : ''; ?>" href="/web-stories.php?category=<?php echo rawurlencode($filter); ?>"><?php echo htmlspecialchars($filter); ?></a><?php endforeach; ?>
    </nav>
    <div class="story-published-grid" style="margin-top:32px">
        <?php foreach ($stories as $story): ?>
            <a class="story-published-card" href="/web-stories/<?php echo rawurlencode((string)$story['slug']); ?>/">
                <img loading="lazy" src="<?php echo htmlspecialchars(hs_local_media_url_v1((string)$story['featured_image'])); ?>" alt="<?php echo htmlspecialchars((string)($story['featured_image_alt'] ?: $story['title'])); ?>">
                <span class="story-published-card-content"><span class="story-published-badge"><?php echo htmlspecialchars(hs_story_category_v1($story)); ?></span><h2><?php echo htmlspecialchars((string)$story['title']); ?></h2><span>Tap to view story ▶</span></span>
            </a>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

