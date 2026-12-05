<?php
declare(strict_types=1);

require_once __DIR__ . '/app/published-glossary-v4.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower((string) ($_GET['term'] ?? '')));
$post = hs_glossary_find($slug);

if (!$post) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    return;
}

$pageTitle = $post['title'] . ' | Himachal Stay Travel Glossary';
$allPosts = hs_published_glossary_posts();
$letter = hs_glossary_letter($post['title']);

$related = array_values(array_filter(
    $allPosts,
    static fn(array $item): bool =>
        $item['slug'] !== $post['slug']
        && hs_glossary_letter($item['title']) === $letter
));
$related = array_slice($related, 0, 4);

include __DIR__ . '/includes/header.php';

/*
 * Resolve assets and internal links relative to the project directory.
 * This supports installations such as http://localhost/staging2/.
 */
$projectBasePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($projectBasePath === '.' || $projectBasePath === '/') {
    $projectBasePath = '';
}

$glossaryDetailCss = $projectBasePath . '/assets/css/glossary-detail-v4.css?v=20261205-02';
?>
<link rel="stylesheet" href="<?= htmlspecialchars($glossaryDetailCss, ENT_QUOTES, 'UTF-8') ?>">

<div class="glossary-detail-page">
    <header class="glossary-detail-hero">
        <div class="container">
            <nav aria-label="Breadcrumb">
                <a href="<?= htmlspecialchars($projectBasePath . '/glossary.php', ENT_QUOTES, 'UTF-8') ?>">Travel Glossary</a>
                <span>›</span>
                <span><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></span>
            </nav>

            <span class="detail-letter"><?= htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') ?></span>
            <h1><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </header>

    <section class="glossary-detail-content">
        <div class="container glossary-detail-layout">
            <article>
                <div class="published-glossary-copy">
                    <?= hs_glossary_clean_html($post['content']) ?>
                </div>

                <aside class="glossary-planning-note">
                    <strong>Plan it with Himachal Stay</strong>
                    <p>Use this term while discussing your dates, route, accommodation, taxi or activities with our local Himachal travel team.</p>
                    <a href="<?= htmlspecialchars($projectBasePath . '/custom-himachal-itinerary', ENT_QUOTES, 'UTF-8') ?>">Create a custom itinerary</a>
                </aside>

                <?php if ($related): ?>
                    <section class="related-glossary">
                        <h2>Related glossary terms</h2>
                        <div>
                            <?php foreach ($related as $item): ?>
                                <a href="<?= htmlspecialchars($projectBasePath . '/glossary.php' . rawurlencode($item['slug']) . '/', ENT_QUOTES, 'UTF-8') ?>">
                                    <strong><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <span><?= htmlspecialchars($item['excerpt'], ENT_QUOTES, 'UTF-8') ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            </article>

            <aside class="glossary-detail-sidebar">
                <div>
                    <small>Published by</small>
                    <strong>Himachal Stay</strong>
                    <span>Local Himachal travel planning</span>
                </div>

                <a href="<?= htmlspecialchars($projectBasePath . '/glossary.php', ENT_QUOTES, 'UTF-8') ?>">← Browse all glossary terms</a>
                <a href="<?= htmlspecialchars($projectBasePath . '/tours.php', ENT_QUOTES, 'UTF-8') ?>">Explore tour packages</a>
                <a href="tel:+919816075319">Call +91 9816075319</a>
            </aside>
        </div>
    </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
