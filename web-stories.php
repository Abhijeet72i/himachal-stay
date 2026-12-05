<?php
$pageTitle = 'Travel Web Stories - Himachal Stay';
$activePage = 'resources';
require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/app/published-content-library-v1.php';

$storyFilters = [
    'All',
    'Must-Visit Places',
    'Unique Stays',
    'Food & Culture',
    'Romantic Escapes',
    'Adventure',
    'Seasonal Picks',
];

$wpStories = [];
foreach (hs_published_stories_v1() as $story) {
    $slug = (string)($story['slug'] ?? '');
    if ($slug === '') {
        continue;
    }
    $wpStories[] = [
        'title' => (string)($story['title'] ?? 'Himachal Web Story'),
        'category' => hs_story_category_v1($story),
        'image' => hs_local_media_url_v1((string)($story['featured_image'] ?? $story['image'] ?? '')),
        'url' => '/web-stories/' . rawurlencode($slug) . '/',
        'size' => count($wpStories) % 2 === 0 ? 'tall' : 'short',
    ];
}

$stories = $wpStories ?: [
    [
        'title' => 'Parvati Valley Kasol',
        'category' => 'Must-Visit Places',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Pulga-Himachal-Pradesh.jpg',
        'url' => 'https://himachalstay.in/web-stories/parvati-valley/',
        'size' => 'tall',
    ],
    [
        'title' => 'Discover Pulga Himachal Pradesh',
        'category' => 'Unique Stays',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Pulga-Himachal-Pradesh.jpg',
        'url' => 'https://himachalstay.in/web-stories/discover-pulga/',
        'size' => 'short',
    ],
    [
        'title' => '7 Best Place for Trekking in Solan 2025',
        'category' => 'Adventure',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/01/7-Best-Place-for-Trekking-in-Solan-2025.jpg',
        'url' => 'https://himachalstay.in/web-stories/best-place-for-trekking-in-solan-2/',
        'size' => 'tall',
    ],
    [
        'title' => 'Pangong Tso Lake',
        'category' => 'Seasonal Picks',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Pangong-Tso-Lake.jpg',
        'url' => 'https://himachalstay.in/web-stories/pangong-tso-lake/',
        'size' => 'short',
    ],
    [
        'title' => 'Sangla Himachal Pradesh',
        'category' => 'Must-Visit Places',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Sangla-himachal-pradesh.jpg',
        'url' => 'https://himachalstay.in/web-stories/sangla-himachal-pradesh/',
        'size' => 'tall',
    ],
    [
        'title' => 'Chhoie Waterfall Tirthan Valley',
        'category' => 'Adventure',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Chhoie-Waterfall-Trithan-Valley.jpg',
        'url' => 'https://himachalstay.in/web-stories/chhoie-waterfall-tirthan-valley/',
        'size' => 'short',
    ],
    [
        'title' => 'Chamba Himachal',
        'category' => 'Food & Culture',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Chamba-himachal.jpg',
        'url' => 'https://himachalstay.in/web-stories/chamba-himachal/',
        'size' => 'tall',
    ],
    [
        'title' => 'Camping in Shimla 2025',
        'category' => 'Adventure',
        'image' => 'https://himachalstay.in/wp-content/uploads/2024/10/Camping-in-Shimla-2025.jpg',
        'url' => 'https://himachalstay.in/web-stories/shimla-camping/',
        'size' => 'short',
    ],
    [
        'title' => 'Chandra Taal Lake Travel Guide',
        'category' => 'Seasonal Picks',
        'image' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=900&q=85',
        'url' => 'blog-details.php',
        'size' => 'tall',
    ],
    [
        'title' => '12 Magical Snowfall Places in Himachal',
        'category' => 'Seasonal Picks',
        'image' => 'https://images.unsplash.com/photo-1593181629936-11c609b8db9b?auto=format&fit=crop&w=900&q=85',
        'url' => 'blog-details.php',
        'size' => 'short',
    ],
    [
        'title' => 'Dharamshala Weekend Plan',
        'category' => 'Food & Culture',
        'image' => 'https://images.unsplash.com/photo-1605649487212-47bdab064df7?auto=format&fit=crop&w=900&q=85',
        'url' => 'blog-details.php',
        'size' => 'short',
    ],
    [
        'title' => 'Romantic Escapes in Shimla and Manali',
        'category' => 'Romantic Escapes',
        'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=85',
        'url' => 'blog-details.php',
        'size' => 'tall',
    ],
];
?>

<main class="web-stories-page">
    <section class="web-story-info">
        <div class="web-story-info-grid">
            <article class="web-story-copy">
                <h2>Travel Web Stories</h2>
                <p>Enjoy interesting travel stories on Himachal Stay. Here you can get information about new destinations, mountain stays, weekend plans, snowy valleys, hidden villages and adventure experiences from home. Immerse yourself in these Himachal travel stories and dream of exploring amazing places across the mountains.</p>
            </article>

            <aside class="web-story-about-card">
                <h3>About Us</h3>
                <p>Welcome to Himachal Stay, your guide for tours, stays, taxis and travel inspiration across the Himalayan paradise.</p>
                <a class="story-outline-btn" href="about.php">Continue Reading</a>
            </aside>
        </div>
    </section>

    <section class="web-story-hero" aria-labelledby="webStoriesHeading">
        <div class="web-story-heading">
            <h1 id="webStoriesHeading">Story-Driven Travel Inspiration</h1>
        </div>

        <div class="story-filter" role="list" aria-label="Filter web stories">
            <?php foreach ($storyFilters as $filter): ?>
                <button class="<?php echo $filter === 'All' ? 'active' : ''; ?>" type="button" data-story-filter="<?php echo htmlspecialchars($filter, ENT_QUOTES); ?>">
                    <?php echo htmlspecialchars($filter); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="stories-masonry">
            <?php foreach ($stories as $story): ?>
                <?php
                $isExternal = str_starts_with($story['url'], 'http');
                ?>
                <a
                    class="story-card story-card--<?php echo htmlspecialchars($story['size'], ENT_QUOTES); ?>"
                    href="<?php echo htmlspecialchars($story['url'], ENT_QUOTES); ?>"
                    data-story-category="<?php echo htmlspecialchars($story['category'], ENT_QUOTES); ?>"
                    <?php echo $isExternal ? 'target="_blank" rel="noopener"' : ''; ?>
                >
                    <img src="<?php echo htmlspecialchars($story['image'], ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($story['title'], ENT_QUOTES); ?>" loading="lazy">
                    <span class="story-badge">WEB STORY</span>
                    <span class="story-book-icon"><i class="fa-solid fa-book-open"></i></span>
                    <h2 class="story-title"><?php echo htmlspecialchars($story['title']); ?></h2>
                    <span class="story-play"><i class="fa-solid fa-play"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
