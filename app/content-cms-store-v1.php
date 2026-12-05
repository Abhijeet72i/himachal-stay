<?php
declare(strict_types=1);

function hs_cms_types_v1(): array
{
    return [
        'blogs' => [
            'label' => 'Blogs',
            'single' => 'Blog post',
            'file' => dirname(__DIR__) . '/storage/content-library/blogs.json',
            'public_base' => '/blog/',
            'icon' => '✍',
        ],
        'glossary' => [
            'label' => 'Glossary',
            'single' => 'Glossary term',
            'file' => dirname(__DIR__) . '/storage/content-library/glossary.json',
            'public_base' => '/glossary/',
            'icon' => 'A',
        ],
        'stories' => [
            'label' => 'Web Stories',
            'single' => 'Web story',
            'file' => dirname(__DIR__) . '/storage/content-library/stories.json',
            'public_base' => '/web-stories/',
            'icon' => '▣',
        ],
    ];
}

function hs_cms_type_config_v1(string $type): array
{
    $types = hs_cms_types_v1();
    return $types[$type] ?? $types['blogs'];
}

function hs_cms_load_v1(string $type): array
{
    $config = hs_cms_type_config_v1($type);
    if (!is_file($config['file'])) {
        return [];
    }
    $decoded = json_decode((string)file_get_contents($config['file']), true);
    return is_array($decoded) ? array_values(array_filter($decoded, 'is_array')) : [];
}

function hs_cms_save_v1(string $type, array $items): void
{
    $config = hs_cms_type_config_v1($type);
    $dir = dirname($config['file']);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $json = json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false || file_put_contents($config['file'], $json . PHP_EOL, LOCK_EX) === false) {
        throw new RuntimeException('Unable to save content library.');
    }
}

function hs_cms_slugify_v1(string $value): string
{
    $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $value = preg_replace('~[^\pL\d]+~u', '-', $value) ?? '';
    $value = trim($value, '-');
    $value = strtolower($value);
    $value = preg_replace('~[^a-z0-9-]+~', '', $value) ?? '';
    return trim($value, '-') ?: 'new-content-' . date('YmdHis');
}

function hs_cms_array_from_csv_v1(string $value): array
{
    $parts = array_map('trim', explode(',', $value));
    return array_values(array_unique(array_filter($parts, static fn(string $part): bool => $part !== '')));
}

function hs_cms_csv_v1(array $value): string
{
    return implode(', ', array_values(array_filter(array_map('strval', $value))));
}

function hs_cms_find_index_v1(array $items, string $slug): ?int
{
    foreach ($items as $index => $item) {
        if ((string)($item['slug'] ?? '') === $slug) {
            return (int)$index;
        }
    }
    return null;
}

function hs_cms_excerpt_from_html_v1(string $html, int $limit = 180): string
{
    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    if ($text === '') {
        return '';
    }
    return mb_strlen($text) > $limit ? rtrim(mb_substr($text, 0, $limit - 1)) . '…' : $text;
}

function hs_cms_public_url_v1(string $type, string $slug): string
{
    $config = hs_cms_type_config_v1($type);
    return rtrim((string)$config['public_base'], '/') . '/' . rawurlencode($slug) . '/';
}

function hs_cms_empty_record_v1(string $type): array
{
    $now = date('c');
    return [
        'id' => 0,
        'type' => $type === 'blogs' ? 'blog' : ($type === 'stories' ? 'web-story' : 'glossary'),
        'slug' => '',
        'status' => 'publish',
        'date' => $now,
        'modified' => $now,
        'title' => '',
        'excerpt' => '',
        'excerpt_html' => '',
        'content_html' => '',
        'content' => '',
        'featured_image' => '',
        'featured_image_alt' => '',
        'categories' => [],
        'tags' => [],
        'seo_title' => '',
        'seo_description' => '',
        'cta_text' => '',
        'cta_url' => '',
    ];
}

function hs_cms_build_record_v1(string $type, array $existing = []): array
{
    $title = trim((string)($_POST['title'] ?? ''));
    $slug = hs_cms_slugify_v1(trim((string)($_POST['slug'] ?? $title)));
    $content = (string)($_POST['content_html'] ?? '');
    $excerpt = trim((string)($_POST['excerpt'] ?? ''));
    if ($excerpt === '') {
        $excerpt = hs_cms_excerpt_from_html_v1($content);
    }
    $image = trim((string)($_POST['featured_image'] ?? ''));
    $alt = trim((string)($_POST['featured_image_alt'] ?? $title));
    $categories = hs_cms_array_from_csv_v1((string)($_POST['categories'] ?? ''));
    $tags = hs_cms_array_from_csv_v1((string)($_POST['tags'] ?? ''));
    $now = date('c');

    $record = array_merge(hs_cms_empty_record_v1($type), $existing, [
        'id' => (int)($existing['id'] ?? 0) ?: time(),
        'type' => $type === 'blogs' ? 'blog' : ($type === 'stories' ? 'web-story' : 'glossary'),
        'slug' => $slug,
        'status' => 'publish',
        'title' => $title,
        'excerpt' => $excerpt,
        'excerpt_html' => '<p>' . htmlspecialchars($excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>',
        'content_html' => $content,
        'content' => $type === 'glossary' ? $content : (string)($existing['content'] ?? $content),
        'featured_image' => $image,
        'image' => $image,
        'cover_image' => $image,
        'featured_image_alt' => $alt,
        'categories' => $categories,
        'tags' => $tags,
        'seo_title' => trim((string)($_POST['seo_title'] ?? '')),
        'seo_description' => trim((string)($_POST['seo_description'] ?? '')),
        'cta_text' => trim((string)($_POST['cta_text'] ?? '')),
        'cta_url' => trim((string)($_POST['cta_url'] ?? '')),
        'modified' => $now,
    ]);

    if (empty($record['date'])) {
        $record['date'] = $now;
    }
    if ($type === 'stories') {
        $record['story_poster'] = array_merge((array)($existing['story_poster'] ?? []), [
            'url' => $image,
            'needsProxy' => false,
        ]);
    }
    return $record;
}

function hs_cms_save_post_v1(string $type): string
{
    $items = hs_cms_load_v1($type);
    $oldSlug = trim((string)($_POST['old_slug'] ?? ''));
    $record = hs_cms_build_record_v1($type, $oldSlug !== '' ? ($items[hs_cms_find_index_v1($items, $oldSlug) ?? -1] ?? []) : []);
    if ($record['title'] === '') {
        throw new InvalidArgumentException('Title is required.');
    }

    $newSlug = (string)$record['slug'];
    $existingIndex = hs_cms_find_index_v1($items, $oldSlug !== '' ? $oldSlug : $newSlug);
    $duplicateIndex = hs_cms_find_index_v1($items, $newSlug);
    if ($duplicateIndex !== null && $duplicateIndex !== $existingIndex) {
        $record['slug'] = $newSlug . '-' . date('His');
    }

    if ($existingIndex !== null) {
        $items[$existingIndex] = $record;
    } else {
        array_unshift($items, $record);
    }
    hs_cms_save_v1($type, $items);
    return (string)$record['slug'];
}

function hs_cms_delete_post_v1(string $type, string $slug): void
{
    $items = array_values(array_filter(hs_cms_load_v1($type), static fn(array $item): bool => (string)($item['slug'] ?? '') !== $slug));
    hs_cms_save_v1($type, $items);
}

function hs_cms_filter_items_v1(array $items, string $query): array
{
    $query = trim(mb_strtolower($query));
    if ($query === '') {
        return $items;
    }
    return array_values(array_filter($items, static function (array $item) use ($query): bool {
        $haystack = mb_strtolower((string)($item['title'] ?? '') . ' ' . (string)($item['slug'] ?? '') . ' ' . (string)($item['excerpt'] ?? '') . ' ' . implode(' ', (array)($item['categories'] ?? [])) . ' ' . implode(' ', (array)($item['tags'] ?? [])));
        return str_contains($haystack, $query);
    }));
}
