<?php
declare(strict_types=1);

require_once __DIR__ . '/app/published-glossary-v4.php';

$pageTitle = 'Travel Glossary | Himachal Stay';
$currentPage = 'resources';

$posts = hs_published_glossary_posts();
$letters = array_merge(['#'], range('A', 'Z'));
$grouped = [];

foreach ($posts as $post) {
    $grouped[hs_glossary_letter($post['title'])][] = $post;
}

include __DIR__ . '/includes/header.php';

/*
 * Resolve the stylesheet relative to the project directory.
 * This supports installations such as http://localhost/staging2/.
 */
$projectBasePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($projectBasePath === '.' || $projectBasePath === '/') {
    $projectBasePath = '';
}

$glossaryCss = $projectBasePath . '/assets/css/glossary.css?v=20261205-02';
?>
<link rel="stylesheet" href="<?= htmlspecialchars($glossaryCss, ENT_QUOTES, 'UTF-8') ?>">

<div class="glossary-page">
    <section class="glossary-hero">
        <div class="glossary-hero__inner">
            <span class="glossary-kicker">Himachal Stay Resources</span>
            <h1>Travel Glossary</h1>
            <p>Explore the travel words, Himachal destinations, stay types, activities and planning terms already published by Himachal Stay.</p>

            <nav class="glossary-alpha" aria-label="Glossary alphabet">
                <?php foreach ($letters as $letter): ?>
                    <?php $target = strtolower($letter === '#' ? 'num' : $letter); ?>

                    <?php if (isset($grouped[$letter])): ?>
                        <a href="#glossary-<?= htmlspecialchars($target, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') ?></a>
                    <?php else: ?>
                        <span><?= htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <section class="glossary-directory">
        <div class="glossary-layout">
            <aside class="glossary-index" aria-label="Glossary index">
                <?php foreach ($letters as $letter): ?>
                    <div class="glossary-index__group">
                        <span><?= htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') ?></span>

                        <?php foreach ($grouped[$letter] ?? [] as $post): ?>
                            <a href="#<?= htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </aside>

            <div class="glossary-content">
                <?php $cardIndex = 0; ?>

                <?php foreach ($letters as $letter): ?>
                    <?php if (empty($grouped[$letter])) continue; ?>
                    <?php $target = strtolower($letter === '#' ? 'num' : $letter); ?>

                    <section class="glossary-letter" id="glossary-<?= htmlspecialchars($target, ENT_QUOTES, 'UTF-8') ?>">
                        <h2><?= htmlspecialchars($letter, ENT_QUOTES, 'UTF-8') ?></h2>

                        <div class="glossary-card-grid">
                            <?php foreach ($grouped[$letter] as $post): ?>
                                <?php $cardIndex++; ?>

                                <a
                                    class="glossary-card <?= $cardIndex % 5 === 0 ? 'is-featured' : '' ?>"
                                    id="<?= htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8') ?>"
                                    href="<?= htmlspecialchars($projectBasePath . '/glossary-detail-v4.php?term=' . rawurlencode($post['slug']), ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <span class="glossary-card__arrow" aria-hidden="true">↗</span>
                                    <h3><?= htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p><?= htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8') ?></p>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
