<?php
declare(strict_types=1);
require_once __DIR__ . '/wp-cms-connector-v1.php';

function hs_content_library_load_v1(string $name): array
{
    static $cache = [];
    if (isset($cache[$name])) {
        return $cache[$name];
    }
    $path = dirname(__DIR__) . '/storage/content-library/' . $name . '.json';
    if (!is_file($path)) {
        return $cache[$name] = [];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache[$name] = is_array($decoded) ? $decoded : [];
}

function hs_published_blogs_v1(): array
{
    $wp = hs_wp_cms_blogs_v1();
    return $wp ?: hs_content_library_load_v1('blogs');
}

function hs_published_stories_v1(): array
{
    $wp = hs_wp_cms_stories_v1();
    return $wp ?: hs_content_library_load_v1('stories');
}

function hs_published_glossary_v1(): array
{
    $wp = hs_wp_cms_glossary_v1();
    return $wp ?: hs_content_library_load_v1('glossary');
}

function hs_find_published_content_v1(string $type, string $slug): ?array
{
    $records = $type === 'story' ? hs_published_stories_v1() : hs_published_blogs_v1();
    foreach ($records as $record) {
        if (($record['slug'] ?? '') === $slug) {
            return $record;
        }
    }
    return null;
}

function hs_local_media_url_v1(string $url): string
{
    if ($url === '') {
        return '/assets/images/logo.png';
    }
    $parts = parse_url(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $path = (string)($parts['path'] ?? '');
    $marker = '/wp-content/uploads/';
    $position = stripos($path, $marker);
    if ($position === false) {
        return $url;
    }
    $relative = rawurldecode(substr($path, $position + strlen($marker)));
    $relative = str_replace('\\', '/', ltrim($relative, '/'));
    $local = dirname(__DIR__) . '/content-media/' . $relative;
    if (is_file($local)) {
        return '/content-media/' . implode('/', array_map('rawurlencode', explode('/', $relative)));
    }
    return $url;
}

function hs_rewrite_published_html_v1(string $html): string
{
    $html = preg_replace_callback(
        '~https?://(?:www\.)?himachalstay\.in/wp-content/uploads/[^\s"\'<>\\]+~iu',
        static fn(array $match): string => hs_local_media_url_v1(html_entity_decode($match[0], ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        $html
    ) ?? $html;

    $blogSlugs = [];
    foreach (hs_published_blogs_v1() as $post) {
        $blogSlugs[(string)($post['slug'] ?? '')] = true;
    }
    $html = preg_replace_callback(
        '~https?://(?:www\.)?himachalstay\.in(/[^"\'\s<>]*)~iu',
        static function (array $match) use ($blogSlugs): string {
            $path = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('~^/web-stories/([^/?#]+)/?~i', $path, $slugMatch)) {
                return '/web-stories/' . rawurlencode($slugMatch[1]) . '/';
            }
            if (preg_match('~^/glossary/([^/?#]+)/?~i', $path, $slugMatch)) {
                return '/glossary/' . rawurlencode($slugMatch[1]) . '/';
            }
            $cleanPath = trim((string)parse_url($path, PHP_URL_PATH), '/');
            if ($cleanPath !== '' && isset($blogSlugs[$cleanPath])) {
                return '/blog/' . rawurlencode($cleanPath) . '/';
            }
            return $path === '' ? '/' : $path;
        },
        $html
    ) ?? $html;

    $html = preg_replace('~\sdata-cmtooltip=("[^"]*"|\'[^\']*\')~isu', '', $html) ?? $html;
    $html = preg_replace('~\sdata-gt-translate-attributes=("[^"]*"|\'[^\']*\')~isu', '', $html) ?? $html;
    $html = preg_replace('~\s(?:aria-describedby|tabindex|role)=("[^"]*"|\'[^\']*\')~iu', '', $html) ?? $html;
    $html = preg_replace('~<script\b[^>]*>.*?</script>~isu', '', $html) ?? $html;
    return $html;
}

function hs_blog_excerpt_v1(array $post, int $limit = 175): string
{
    $text = trim((string)($post['excerpt'] ?? ''));
    if ($text === '') {
        $text = trim(strip_tags((string)($post['content_html'] ?? '')));
    }
    $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, $limit - 1)) . '…';
}

function hs_story_category_v1(array $story): string
{
    $haystack = mb_strtolower(
        (string)($story['title'] ?? '') . ' ' .
        (string)($story['excerpt'] ?? '') . ' ' .
        implode(' ', (array)($story['categories'] ?? []))
    );
    $groups = [
        'Adventure' => ['trek', 'rafting', 'adventure', 'paragliding', 'hiking'],
        'Food & Culture' => ['food', 'cuisine', 'temple', 'culture', 'festival'],
        'Romantic Escapes' => ['honeymoon', 'romantic', 'couple'],
        'Seasonal Picks' => ['winter', 'snow', 'monsoon', 'summer'],
        'Unique Stays' => ['hotel', 'stay', 'resort', 'hostel', 'homestay'],
    ];
    foreach ($groups as $category => $needles) {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return $category;
            }
        }
    }
    return 'Must-Visit Places';
}