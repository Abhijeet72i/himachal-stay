<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/published-content-library-v1.php';

$root = dirname(__DIR__);
$errors = [];
$counts = ['blogs' => 0, 'stories' => 0, 'glossary' => 0, 'local_featured' => 0, 'remote_featured' => 0];

foreach ([
    'blogs' => hs_published_blogs_v1(),
    'stories' => hs_published_stories_v1(),
    'glossary' => hs_published_glossary_v1(),
] as $type => $records) {
    $counts[$type] = count($records);
    $slugs = [];
    foreach ($records as $record) {
        $slug = (string)($record['slug'] ?? '');
        if ($slug === '') {
            $errors[] = $type . ': record without slug';
        } elseif (isset($slugs[$slug])) {
            $errors[] = $type . ': duplicate slug ' . $slug;
        }
        $slugs[$slug] = true;
        if (in_array($type, ['blogs', 'stories'], true)) {
            $image = hs_local_media_url_v1((string)($record['featured_image'] ?? ''));
            if (str_starts_with($image, '/content-media/')) {
                $relative = rawurldecode(substr($image, strlen('/content-media/')));
                if (!is_file($root . '/content-media/' . $relative)) {
                    $errors[] = $type . ': missing local featured image for ' . $slug;
                } else {
                    $counts['local_featured']++;
                }
            } else {
                $counts['remote_featured']++;
            }
        }
    }
}

printf(
    "Content audit: %d blogs, %d stories, %d glossary terms; %d local featured images, %d remote fallbacks; %d errors.\n",
    $counts['blogs'],
    $counts['stories'],
    $counts['glossary'],
    $counts['local_featured'],
    $counts['remote_featured'],
    count($errors)
);
foreach ($errors as $error) {
    echo '- ' . $error . PHP_EOL;
}
exit($errors ? 1 : 0);

