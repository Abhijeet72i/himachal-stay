<?php
declare(strict_types=1);

function hs_wp_cms_config_v1(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }
    $all = require __DIR__ . '/config.php';
    $cms = is_array($all['cms'] ?? null) ? $all['cms'] : [];
    return $config = [
        'enabled' => (bool)($cms['enabled'] ?? true),
        'base_url' => rtrim((string)($cms['base_url'] ?? 'https://himachalstay.in'), '/'),
        'wp_admin_url' => (string)($cms['wp_admin_url'] ?? 'https://himachalstay.in/wp-admin/'),
        'cache_seconds' => max(60, (int)($cms['cache_seconds'] ?? 900)),
        'request_timeout' => max(3, (int)($cms['request_timeout'] ?? 12)),
    ];
}

function hs_wp_cms_enabled_v1(): bool
{
    $config = hs_wp_cms_config_v1();
    return $config['enabled'] && $config['base_url'] !== '';
}

function hs_wp_cms_admin_url_v1(): string
{
    return (string)hs_wp_cms_config_v1()['wp_admin_url'];
}

function hs_wp_cms_fetch_json_v1(string $endpoint, array $query = []): ?array
{
    if (!hs_wp_cms_enabled_v1()) {
        return null;
    }
    $config = hs_wp_cms_config_v1();
    $url = $config['base_url'] . '/wp-json/wp/v2/' . ltrim($endpoint, '/');
    if ($query) {
        $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($query);
    }

    $cacheDir = dirname(__DIR__) . '/storage/wp-cms-cache';
    $cacheFile = $cacheDir . '/' . preg_replace('/[^a-z0-9_.-]+/i', '-', $endpoint . '-' . md5($url)) . '.json';
    if (is_file($cacheFile) && (time() - (int)filemtime($cacheFile)) < (int)$config['cache_seconds']) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            return $cached;
        }
    }

    $context = stream_context_create([
        'http' => [
            'timeout' => (int)$config['request_timeout'],
            'ignore_errors' => true,
            'header' => "Accept: application/json\r\nUser-Agent: HimachalStay-HeadlessCMS/1.0\r\n",
        ],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $raw = @file_get_contents($url, false, $context);
    if (!is_string($raw) || trim($raw) === '') {
        return null;
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded) || isset($decoded['code'])) {
        return null;
    }
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0775, true);
    }
    @file_put_contents($cacheFile, json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
    return $decoded;
}

function hs_wp_cms_fetch_all_v1(array $endpoints, array $query = [], int $maxPages = 5): array
{
    foreach ($endpoints as $endpoint) {
        $items = [];
        for ($page = 1; $page <= $maxPages; $page++) {
            $batch = hs_wp_cms_fetch_json_v1((string)$endpoint, array_merge([
                'per_page' => 100,
                'page' => $page,
                '_embed' => '1',
            ], $query));
            if (!is_array($batch) || !$batch) {
                break;
            }
            foreach ($batch as $record) {
                if (is_array($record) && !isset($record['code'])) {
                    $items[] = $record;
                }
            }
            if (count($batch) < 100) {
                break;
            }
        }
        if ($items) {
            return $items;
        }
    }
    return [];
}

function hs_wp_text_v1(mixed $value): string
{
    if (is_array($value)) {
        $value = $value['rendered'] ?? reset($value) ?: '';
    }
    $text = html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string)preg_replace('/\s+/u', ' ', $text));
}

function hs_wp_html_v1(mixed $value): string
{
    if (is_array($value)) {
        $value = $value['rendered'] ?? '';
    }
    return (string)$value;
}

function hs_wp_terms_v1(array $post): array
{
    $terms = [];
    foreach ((array)($post['_embedded']['wp:term'] ?? []) as $group) {
        foreach ((array)$group as $term) {
            if (is_array($term) && !empty($term['name'])) {
                $terms[] = hs_wp_text_v1($term['name']);
            }
        }
    }
    return array_values(array_unique(array_filter($terms)));
}

function hs_wp_featured_image_v1(array $post): string
{
    $media = $post['_embedded']['wp:featuredmedia'][0] ?? null;
    return is_array($media) ? (string)($media['source_url'] ?? $media['media_details']['sizes']['large']['source_url'] ?? '') : '';
}

function hs_wp_normalize_content_v1(array $post, string $type): array
{
    $title = hs_wp_text_v1($post['title'] ?? '');
    $content = hs_wp_html_v1($post['content'] ?? '');
    $excerpt = hs_wp_text_v1($post['excerpt'] ?? '');
    if ($excerpt === '') {
        $excerpt = mb_strimwidth(hs_wp_text_v1($content), 0, 220, '…');
    }
    $terms = hs_wp_terms_v1($post);
    $image = hs_wp_featured_image_v1($post);
    $date = (string)($post['date'] ?? $post['modified'] ?? date('c'));
    $slug = preg_replace('/[^a-z0-9-]/', '', strtolower((string)($post['slug'] ?? ''))) ?: strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));

    $record = [
        'id' => (int)($post['id'] ?? 0),
        'slug' => $slug,
        'title' => $title ?: ucfirst(str_replace('-', ' ', $slug)),
        'date' => $date,
        'modified' => (string)($post['modified'] ?? $date),
        'excerpt' => $excerpt,
        'excerpt_html' => hs_wp_html_v1($post['excerpt'] ?? ''),
        'content_html' => $content,
        'featured_image' => $image,
        'image' => $image,
        'cover_image' => $image,
        'featured_image_alt' => hs_wp_text_v1($post['_embedded']['wp:featuredmedia'][0]['alt_text'] ?? $title),
        'categories' => $terms,
        'tags' => $terms,
        'source_url' => (string)($post['link'] ?? ''),
        'cms_source' => 'wordpress',
        'status' => 'publish',
    ];
    if ($type === 'glossary') {
        $record['content'] = $content;
    }
    if ($type === 'story') {
        $record['story_poster'] = ['url' => $image];
        $record['url'] = '/web-stories/' . rawurlencode($slug) . '/';
    }
    return $record;
}

function hs_wp_cms_blogs_v1(): array
{
    $posts = hs_wp_cms_fetch_all_v1(['posts'], ['status' => 'publish'], 6);
    return array_values(array_map(static fn(array $post): array => hs_wp_normalize_content_v1($post, 'blog'), $posts));
}

function hs_wp_cms_glossary_v1(): array
{
    $posts = hs_wp_cms_fetch_all_v1(['glossary', 'defined-term', 'defined_terms'], ['status' => 'publish'], 5);
    $records = array_values(array_map(static fn(array $post): array => hs_wp_normalize_content_v1($post, 'glossary'), $posts));
    usort($records, static fn(array $a, array $b): int => strcasecmp((string)$a['title'], (string)$b['title']));
    return $records;
}

function hs_wp_cms_stories_v1(): array
{
    $posts = hs_wp_cms_fetch_all_v1(['web-story', 'web-stories', 'stories'], ['status' => 'publish'], 4);
    return array_values(array_map(static fn(array $post): array => hs_wp_normalize_content_v1($post, 'story'), $posts));
}