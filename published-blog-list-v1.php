
<?php
require_once __DIR__ . '/app/published-content-library-v1.php';

/*
|--------------------------------------------------------------------------
| Page settings
|--------------------------------------------------------------------------
*/

$pageTitle = 'Himachal Travel Blog';
$activePage = 'blog';

/*
|--------------------------------------------------------------------------
| Project base URL
|--------------------------------------------------------------------------
| Works both:
| http://localhost/blog.php
| http://localhost/staging2/blog.php
*/

$siteBase = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$siteBase = rtrim($siteBase, '/');

if ($siteBase === '.' || $siteBase === '/') {
    $siteBase = '';
}

$blogUrl = $siteBase . '/blog.php';

/*
|--------------------------------------------------------------------------
| Local URL helper
|--------------------------------------------------------------------------
| Adds the project folder to local URLs.
| External URLs remain unchanged.
*/

$localUrl = static function (string $url) use ($siteBase): string {
    $url = trim($url);

    if ($url === '') {
        return '';
    }

    // Keep external URLs and data URLs unchanged.
    if (preg_match('~^(https?:)?//|^data:~i', $url)) {
        return $url;
    }

    // Avoid adding the project folder twice.
    if ($siteBase !== '' && strpos($url, $siteBase . '/') === 0) {
        return $url;
    }

    return $siteBase . '/' . ltrim($url, '/');
};

/*
|--------------------------------------------------------------------------
| Load blog posts
|--------------------------------------------------------------------------
*/

$allPosts = hs_published_blogs_v1();

$query = trim((string)($_GET['q'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));

/*
|--------------------------------------------------------------------------
| Search and category filtering
|--------------------------------------------------------------------------
*/

$filtered = array_values(
    array_filter(
        $allPosts,
        static function (array $post) use ($query, $category): bool {
            $title = (string)($post['title'] ?? '');
            $excerpt = (string)($post['excerpt'] ?? '');

            if (
                $query !== ''
                && stripos($title . ' ' . $excerpt, $query) === false
            ) {
                return false;
            }

            if (
                $category !== ''
                && !in_array(
                    $category,
                    (array)($post['categories'] ?? []),
                    true
                )
            ) {
                return false;
            }

            return true;
        }
    )
);

/*
|--------------------------------------------------------------------------
| Category counts
|--------------------------------------------------------------------------
*/

$categories = [];

foreach ($allPosts as $post) {
    foreach ((array)($post['categories'] ?? []) as $name) {
        $categories[$name] = ($categories[$name] ?? 0) + 1;
    }
}

arsort($categories);

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/

$perPage = 10;

$page = max(1, (int)($_GET['page'] ?? 1));

$pages = max(
    1,
    (int)ceil(count($filtered) / $perPage)
);

$page = min($page, $pages);

$posts = array_slice(
    $filtered,
    ($page - 1) * $perPage,
    $perPage
);

/*
|--------------------------------------------------------------------------
| Header
|--------------------------------------------------------------------------
*/

require __DIR__ . '/includes/header.php';
?>

<!-- Blog stylesheet -->
<link
    rel="stylesheet"
    href="<?php echo htmlspecialchars(
        $localUrl('/assets/css/published-content-v1.css?v=20261201-2'),
        ENT_QUOTES,
        'UTF-8'
    ); ?>"
>

<!-- Blog hero -->
<section class="inner-hero blog-page-hero">
    <div class="inner-hero-content">
        <h1>Himachal Travel Blog</h1>

        <p>
            <a href="<?php echo htmlspecialchars($localUrl('/'), ENT_QUOTES, 'UTF-8'); ?>">
                Home
            </a>

            <span>•</span>

            Local guides, ideas and stories
        </p>
    </div>
</section>

<!-- Blog listing -->
<main class="published-content-shell">

    <!-- Search and filters -->
    <div class="published-toolbar">

        <div>
            <h2>
                <?php echo number_format(count($filtered)); ?>
                travel guides
            </h2>

            <p>
                Real Himachal inspiration from the Himachal Stay library.
            </p>
        </div>

        <form
            class="published-search"
            method="get"
            action="<?php echo htmlspecialchars($blogUrl, ENT_QUOTES, 'UTF-8'); ?>"
        >

            <input
                type="search"
                name="q"
                value="<?php echo htmlspecialchars($query, ENT_QUOTES, 'UTF-8'); ?>"
                placeholder="Search destinations, activities…"
            >

            <select name="category">

                <option value="">
                    All categories
                </option>

                <?php foreach ($categories as $name => $count): ?>

                    <option
                        value="<?php echo htmlspecialchars((string)$name, ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo $category === $name ? 'selected' : ''; ?>
                    >
                        <?php echo htmlspecialchars((string)$name, ENT_QUOTES, 'UTF-8'); ?>
                        (<?php echo (int)$count; ?>)
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Search
            </button>

        </form>

    </div>

    <!-- Blog cards grid -->
    <div class="published-grid">

        <?php foreach ($posts as $post): ?>

            <?php
            $slug = (string)($post['slug'] ?? '');

            $url = $localUrl(
                '/blog/' . rawurlencode($slug) . '/'
            );

            $image = $localUrl(
                hs_local_media_url_v1(
                    (string)($post['featured_image'] ?? '')
                )
            );

            $title = (string)($post['title'] ?? '');

            $imageAlt = (string)(
                $post['featured_image_alt'] ?? $title
            );

            $postDate = (string)($post['date'] ?? '');

            $postCategory = (string)(
                $post['categories'][0] ?? 'Travel Guide'
            );
            ?>

            <article class="published-card">

                <!-- Blog image -->
                <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">

                    <img
                        loading="lazy"
                        src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                </a>

                <!-- Blog content -->
                <div class="published-card-body">

                    <div class="published-meta">

                        <span>
                            <?php
                            $timestamp = strtotime($postDate);

                            echo htmlspecialchars(
                                $timestamp !== false
                                    ? date('d M Y', $timestamp)
                                    : $postDate,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>
                        </span>

                        <span>
                            <?php echo htmlspecialchars($postCategory, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                    </div>

                    <h2>
                        <a href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </h2>

                    <p>
                        <?php
                        echo htmlspecialchars(
                            hs_blog_excerpt_v1($post),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                    </p>

                    <a
                        class="published-read"
                        href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"
                    >
                        Read guide →
                    </a>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

    <!-- No results -->
    <?php if (empty($posts)): ?>

        <div class="published-no-results">
            <h2>No travel guides found</h2>

            <p>
                Try another destination, search term or category.
            </p>

            <a href="<?php echo htmlspecialchars($blogUrl, ENT_QUOTES, 'UTF-8'); ?>">
                View all travel guides
            </a>
        </div>

    <?php endif; ?>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>

        <nav class="published-pagination" aria-label="Blog pages">

            <?php for ($number = 1; $number <= $pages; $number++): ?>

                <?php
                $params = [
                    'q' => $query,
                    'category' => $category,
                    'page' => $number
                ];

                $params = array_filter(
                    $params,
                    static fn($value): bool => $value !== ''
                );

                $paginationUrl = $blogUrl . '?' . http_build_query($params);
                ?>

                <a
                    class="<?php echo $number === $page ? 'active' : ''; ?>"
                    href="<?php echo htmlspecialchars($paginationUrl, ENT_QUOTES, 'UTF-8'); ?>"
                    <?php echo $number === $page ? 'aria-current="page"' : ''; ?>
                >
                    <?php echo $number; ?>
                </a>

            <?php endfor; ?>

        </nav>

    <?php endif; ?>

</main>

<?php
require __DIR__ . '/includes/footer.php';
?>
