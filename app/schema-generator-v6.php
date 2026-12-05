<?php
declare(strict_types=1);
require_once __DIR__ . '/schema-generator-v5.php';

function hs_schema_add_reviews_v6(array $schema, array $data): array
{
    if ($data['page_type'] !== 'tour') return $schema;
    $slug = (string)($data['query']['tour'] ?? '');
    if ($slug === '') return $schema;
    try {
        require_once __DIR__ . '/bootstrap.php';
        require_once __DIR__ . '/tour-review-schema-v2.php';
        $pdo = hs_db();
        hs_ensure_tour_review_schema($pdo);
        $stmt = $pdo->prepare(
            "SELECT customer_name,overall_rating,review_text,DATE(created_at) AS review_date
             FROM tour_reviews WHERE tour_slug=? AND status='approved'
             ORDER BY created_at DESC LIMIT 20"
        );
        $stmt->execute([$slug]);
        $reviews = $stmt->fetchAll();
        if (!$reviews) return $schema;
        $average = round(array_sum(array_map(static fn(array $row): int => (int)$row['overall_rating'], $reviews)) / count($reviews), 1);
        foreach ($schema['@graph'] as &$node) {
            if (!in_array('TouristTrip', (array)($node['@type'] ?? []), true)) continue;
            $node['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $average,
                'reviewCount' => count($reviews),
                'bestRating' => 5,
                'worstRating' => 1,
            ];
            $node['review'] = array_map(static fn(array $row): array => [
                '@type' => 'Review',
                'author' => ['@type' => 'Person', 'name' => (string)$row['customer_name']],
                'datePublished' => (string)$row['review_date'],
                'reviewBody' => (string)$row['review_text'],
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => (int)$row['overall_rating'],
                    'bestRating' => 5,
                    'worstRating' => 1,
                ],
            ], $reviews);
        }
        unset($node);
    } catch (Throwable) {
        return $schema;
    }
    return $schema;
}

function hs_schema_inject_html_v6(string $html): string
{
    if ($html === '' || stripos($html, '</head>') === false || stripos($html, '<html') === false) return $html;
    if (stripos($html, 'id="hs-jsonld"') !== false) return $html;
    $data = hs_schema_page_data($html);
    $schema = hs_schema_refine_v3(hs_schema_generate($data['page_type'], $data), $data);
    if ($data['page_type'] !== 'taxi' && $data['page_type'] !== 'taxi_listing') {
        $visibleFaq = hs_schema_visible_faq($html);
        foreach ($schema['@graph'] as $index => $node) {
            if (!in_array('FAQPage', (array)($node['@type'] ?? []), true)) continue;
            if (!$visibleFaq) unset($schema['@graph'][$index]);
            else $schema['@graph'][$index] = hs_schema_faq_node($data['url'], $visibleFaq);
        }
        $schema['@graph'] = array_values($schema['@graph']);
    }
    $schema = hs_schema_augment_v5($schema, $data, $html);
    $schema = hs_schema_add_reviews_v6($schema, $data);
    $json = json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json)) return $html;
    $injection = '<script id="hs-jsonld" type="application/ld+json">' . $json . '</script>' .
        '<script src="/assets/js/schema-generator-v1.js?v=20260705-01" defer></script>';
    return preg_replace('/<\/head>/i', $injection . '</head>', $html, 1) ?? $html;
}
