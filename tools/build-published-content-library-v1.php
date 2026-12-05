<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$sourceDir = $root . '/storage/content-migration';
$outputDir = $root . '/storage/content-library';

if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
    throw new RuntimeException('Unable to create content library directory.');
}

function hs_load_json_file(string $path): array
{
    if (!is_file($path)) {
        throw new RuntimeException('Missing source file: ' . $path);
    }
    $data = json_decode((string)file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    return is_array($data) ? $data : [];
}

function hs_text(string $html): string
{
    $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string)preg_replace('/\s+/u', ' ', $text));
}

function hs_rendered(array $record, string $key): string
{
    $value = $record[$key] ?? '';
    if (is_array($value)) {
        return (string)($value['rendered'] ?? $value['raw'] ?? '');
    }
    return is_string($value) ? $value : '';
}

function hs_terms(array $record): array
{
    $result = ['categories' => [], 'tags' => []];
    $groups = $record['_embedded']['wp:term'] ?? [];
    if (!is_array($groups)) {
        return $result;
    }
    foreach ($groups as $group) {
        if (!is_array($group)) {
            continue;
        }
        foreach ($group as $term) {
            if (!is_array($term)) {
                continue;
            }
            $taxonomy = (string)($term['taxonomy'] ?? '');
            $name = hs_text((string)($term['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            if ($taxonomy === 'category') {
                $result['categories'][] = $name;
            } elseif ($taxonomy === 'post_tag') {
                $result['tags'][] = $name;
            }
        }
    }
    $result['categories'] = array_values(array_unique($result['categories']));
    $result['tags'] = array_values(array_unique($result['tags']));
    return $result;
}

function hs_first_url(mixed $value): string
{
    if (is_string($value) && preg_match('~^https?://~i', $value)) {
        return $value;
    }
    if (!is_array($value)) {
        return '';
    }
    foreach (['source_url', 'url', 'src', 'poster', 'image', 'full'] as $key) {
        if (array_key_exists($key, $value)) {
            $found = hs_first_url($value[$key]);
            if ($found !== '') {
                return $found;
            }
        }
    }
    foreach ($value as $child) {
        $found = hs_first_url($child);
        if ($found !== '') {
            return $found;
        }
    }
    return '';
}

function hs_featured_image(array $record): array
{
    $media = $record['_embedded']['wp:featuredmedia'][0] ?? [];
    $url = hs_first_url($media);
    if ($url === '') {
        $url = hs_first_url($record['story_poster'] ?? []);
    }
    $alt = '';
    if (is_array($media)) {
        $alt = hs_text((string)($media['alt_text'] ?? $media['caption']['rendered'] ?? ''));
    }
    return ['url' => $url, 'alt' => $alt];
}

function hs_collect_upload_paths(mixed $value, array &$paths): void
{
    if (is_array($value)) {
        foreach ($value as $child) {
            hs_collect_upload_paths($child, $paths);
        }
        return;
    }
    if (!is_string($value) || stripos($value, 'wp-content/uploads/') === false) {
        return;
    }
    preg_match_all(
        '~https?://(?:www\.)?himachalstay\.in/wp-content/uploads/([^\s"\'<>\\\\?#]+)~iu',
        html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        $matches
    );
    foreach ($matches[1] ?? [] as $relative) {
        $relative = rawurldecode((string)$relative);
        $relative = str_replace('\\', '/', $relative);
        $relative = ltrim($relative, '/');
        if ($relative !== '' && !str_contains($relative, '..')) {
            $paths[$relative] = true;
        }
    }
}

function hs_normalize_record(array $record, string $type): array
{
    $titleHtml = hs_rendered($record, 'title');
    $content = hs_rendered($record, 'content');
    $excerpt = hs_rendered($record, 'excerpt');
    $image = hs_featured_image($record);
    $terms = hs_terms($record);

    $normalized = [
        'id' => (int)($record['id'] ?? 0),
        'type' => $type,
        'slug' => (string)($record['slug'] ?? ''),
        'status' => (string)($record['status'] ?? 'publish'),
        'date' => (string)($record['date'] ?? ''),
        'modified' => (string)($record['modified'] ?? ''),
        'source_url' => (string)($record['link'] ?? ''),
        'title' => hs_text($titleHtml),
        'excerpt' => hs_text($excerpt !== '' ? $excerpt : $content),
        'excerpt_html' => $excerpt,
        'content_html' => $content,
        'featured_image' => $image['url'],
        'featured_image_alt' => $image['alt'],
        'categories' => $terms['categories'],
        'tags' => $terms['tags'],
    ];

    if ($type === 'story') {
        $normalized['story_poster'] = $record['story_poster'] ?? null;
        $normalized['story_data'] = $record['story_data'] ?? null;
    }

    return $normalized;
}

$postRecords = hs_load_json_file($sourceDir . '/posts-live.json');
$storyRecords = hs_load_json_file($sourceDir . '/stories-live.json');
$glossaryRecords = array_merge(
    hs_load_json_file($sourceDir . '/glossary-1.json'),
    hs_load_json_file($sourceDir . '/glossary-2.json')
);

$uploads = [];
foreach ([$postRecords, $storyRecords, $glossaryRecords] as $records) {
    hs_collect_upload_paths($records, $uploads);
}

$blogs = array_map(static fn(array $record): array => hs_normalize_record($record, 'blog'), $postRecords);
$stories = array_map(static fn(array $record): array => hs_normalize_record($record, 'story'), $storyRecords);
$glossary = array_map(static fn(array $record): array => hs_normalize_record($record, 'glossary'), $glossaryRecords);

usort($blogs, static fn(array $a, array $b): int => strcmp($b['date'], $a['date']));
usort($stories, static fn(array $a, array $b): int => strcmp($b['date'], $a['date']));
usort($glossary, static fn(array $a, array $b): int => strnatcasecmp($a['title'], $b['title']));
ksort($uploads, SORT_NATURAL | SORT_FLAG_CASE);

$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT;
file_put_contents($outputDir . '/blogs.json', json_encode($blogs, $jsonFlags | JSON_THROW_ON_ERROR));
file_put_contents($outputDir . '/stories.json', json_encode($stories, $jsonFlags | JSON_THROW_ON_ERROR));
file_put_contents($outputDir . '/glossary.json', json_encode($glossary, $jsonFlags | JSON_THROW_ON_ERROR));

$archivePrefix = './domains/himachalstay.in/public_html/wp-content/uploads/';
$manifest = [];
foreach (array_keys($uploads) as $relative) {
    $manifest[] = $archivePrefix . $relative;
}
file_put_contents($outputDir . '/media-archive-manifest.txt', implode(PHP_EOL, $manifest) . PHP_EOL);
file_put_contents($outputDir . '/media-relative-manifest.txt', implode(PHP_EOL, array_keys($uploads)) . PHP_EOL);

printf(
    "Published content library built: %d blogs, %d stories, %d glossary terms, %d referenced media files.\n",
    count($blogs),
    count($stories),
    count($glossary),
    count($uploads)
);
