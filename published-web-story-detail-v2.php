<?php
declare(strict_types=1);
require_once __DIR__ . '/app/published-content-library-v1.php';

function hs_story_rewrite_local_v2(string $html): string
{
    return preg_replace_callback(
        '~https?://(?:www\.)?himachalstay\.in/wp-content/uploads/[^\s"\'<>\\\\]+~iu',
        static fn(array $match): string => hs_local_media_url_v1(html_entity_decode($match[0], ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        $html
    ) ?? $html;
}

$slug = trim((string)($_GET['slug'] ?? ''));
$story = hs_find_published_content_v1('story', $slug);
if (!$story) {
    http_response_code(404);
    echo '<!doctype html><html><body><h1>Story not found</h1><a href="/web-stories.php">View all stories</a></body></html>';
    return;
}
$raw = (string)$story['content_html'];
preg_match('~<style\s+amp-custom[^>]*>(.*?)</style>~isu', $raw, $styleMatch);
preg_match('~<amp-story\b.*?</amp-story>~isu', $raw, $storyMatch);
$customCss = str_replace(['<p>', '</p>'], '', (string)($styleMatch[1] ?? ''));
$storyMarkup = (string)($storyMatch[0] ?? '');
$storyMarkup = preg_replace('~</?p>\s*(?=</?amp-(?:story|img|video|audio))~iu', '', $storyMarkup) ?? $storyMarkup;
$storyMarkup = preg_replace('~(</amp-(?:story|img|video|audio)>)\s*</?p>~iu', '$1', $storyMarkup) ?? $storyMarkup;
$storyMarkup = hs_story_rewrite_local_v2($storyMarkup);
$poster = hs_local_media_url_v1((string)$story['featured_image']);
?><!doctype html>
<html amp lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <title><?php echo htmlspecialchars((string)$story['title']); ?> | Himachal Stay</title>
    <link rel="canonical" href="/web-stories/<?php echo rawurlencode((string)$story['slug']); ?>/">
    <meta property="og:image" content="<?php echo htmlspecialchars($poster); ?>">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <script async custom-element="amp-story" src="https://cdn.ampproject.org/v0/amp-story-1.0.js"></script>
    <style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style>
    <noscript><style amp-boilerplate>body{-webkit-animation:none;animation:none}</style></noscript>
    <style amp-custom><?php echo $customCss; ?>.story-back{position:fixed;z-index:9999;left:16px;top:16px;background:#fff;color:#123b2c;padding:10px 15px;border-radius:999px;text-decoration:none;font:700 14px Arial}</style>
</head>
<body>
<a class="story-back" href="/web-stories.php">← All stories</a>
<?php echo $storyMarkup !== '' ? $storyMarkup : '<main><h1>' . htmlspecialchars((string)$story['title']) . '</h1><img src="' . htmlspecialchars($poster) . '" alt=""></main>'; ?>
</body>
</html>

