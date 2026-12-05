<?php
declare(strict_types=1);
require_once __DIR__ . '/wp-cms-connector-v1.php';

function hs_published_glossary_posts(bool $refresh = false): array
{
    $cacheDir = dirname(__DIR__) . '/storage';
    $cacheFile = $cacheDir . '/published-glossary-v4.json';
    $cacheLifetime = 86400;
    if (!$refresh && is_file($cacheFile) && (time() - (int)filemtime($cacheFile)) < $cacheLifetime) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cached) && $cached) {
            return $cached;
        }
    }

    $posts = [];
    $context = stream_context_create([
        'http' => [
            'timeout' => 18,
            'ignore_errors' => true,
            'header' => "Accept: application/json\r\nUser-Agent: HimachalStay-Local-Catalog/1.0\r\n",
        ],
        'ssl' => ['verify_peer'=>true, 'verify_peer_name'=>true],
    ]);
    for ($page = 1; $page <= 3; $page++) {
        $url = 'https://himachalstay.in/wp-json/wp/v2/glossary?per_page=100&page=' . $page .
            '&_fields=slug,title,excerpt,content,link';
        $raw = @file_get_contents($url, false, $context);
        if (!is_string($raw) || $raw === '') {
            break;
        }
        $batch = json_decode($raw, true);
        if (!is_array($batch) || !$batch) {
            break;
        }
        foreach ($batch as $post) {
            if (!is_array($post) || empty($post['slug'])) {
                continue;
            }
            $title = hs_glossary_plain_text($post['title']['rendered'] ?? $post['slug']);
            $excerpt = hs_glossary_plain_text($post['excerpt']['rendered'] ?? '');
            $content = (string)($post['content']['rendered'] ?? '');
            if ($excerpt === '') {
                $excerpt = mb_strimwidth(hs_glossary_plain_text($content), 0, 230, 'â€¦');
            }
            $posts[] = [
                'slug' => preg_replace('/[^a-z0-9-]/', '', strtolower((string)$post['slug'])),
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => $content,
                'source_url' => (string)($post['link'] ?? ''),
            ];
        }
        if (count($batch) < 100) {
            break;
        }
    }

    if ($posts) {
        usort($posts, static fn(array $a, array $b): int => strcasecmp($a['title'], $b['title']));
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }
        @file_put_contents($cacheFile, json_encode($posts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        return $posts;
    }

    if (is_file($cacheFile)) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cached) && $cached) {
            return $cached;
        }
    }
    return hs_local_glossary_fallback();
}

function hs_glossary_plain_text(mixed $value): string
{
    $text = html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string)preg_replace('/\s+/u', ' ', $text));
}

function hs_glossary_letter(string $title): string
{
    $first = strtoupper(mb_substr(trim($title), 0, 1));
    return preg_match('/^[A-Z]$/', $first) ? $first : '#';
}

function hs_glossary_clean_html(string $html): string
{
    $html = preg_replace('#<(script|style|iframe|form|input|button)[^>]*>.*?</\1>#is', '', $html) ?? '';
    $html = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/is', '', $html) ?? '';
    $html = preg_replace('/\s(href|src)\s*=\s*(["\'])javascript:.*?\2/is', '', $html) ?? '';
    $allowed = '<h2><h3><h4><p><ul><ol><li><strong><b><em><i><blockquote><a><img><figure><figcaption><table><thead><tbody><tr><th><td><br><hr>';
    return strip_tags($html, $allowed);
}

function hs_local_glossary_fallback(): array
{
    $source = @file_get_contents(dirname(__DIR__) . '/glossary.php');
    if (!is_string($source)) {
        return [];
    }
    preg_match_all(
        "/\\['term'\\s*=>\\s*'((?:\\\\'|[^'])*)',\\s*'definition'\\s*=>\\s*'((?:\\\\'|[^'])*)'\\]/u",
        $source,
        $matches,
        PREG_SET_ORDER
    );
    $posts = [];
    foreach ($matches as $match) {
        $title = str_replace("\\'", "'", $match[1]);
        $excerpt = str_replace("\\'", "'", $match[2]);
        $slug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
        $posts[] = [
            'slug'=>$slug,
            'title'=>$title,
            'excerpt'=>$excerpt,
            'content'=>'<p>' . htmlspecialchars($excerpt, ENT_QUOTES, 'UTF-8') . '</p>',
            'source_url'=>'',
        ];
    }
    usort($posts, static fn(array $a, array $b): int => strcasecmp($a['title'], $b['title']));
    return $posts;
}

function hs_glossary_find(string $slug): ?array
{
    foreach (hs_published_glossary_posts() as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}
