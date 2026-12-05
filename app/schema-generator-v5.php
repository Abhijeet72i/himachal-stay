<?php
declare(strict_types=1);
require_once __DIR__ . '/schema-generator-v4.php';

function hs_schema_augment_v5(array $schema, array $data, string $html): array
{
    $graph = $schema['@graph'] ?? [];
    $organizationId = $data['base'] . '/#organization';
    $personId = $data['base'] . '/#vikesh-verma';
    $serviceAreaId = $data['base'] . '/#service-area';
    $catalogId = $data['base'] . '/#service-catalog';

    foreach ($graph as &$node) {
        $types = (array)($node['@type'] ?? []);
        if (in_array('TravelAgency', $types, true)) {
            $node['founder'] = ['@id' => $personId];
            $node['location'] = ['@id' => $serviceAreaId];
            $node['contactPoint'] = [
                '@type' => 'ContactPoint',
                'telephone' => '+91-9816075319',
                'email' => 'info@himachalstay.in',
                'contactType' => 'customer service',
                'areaServed' => 'IN-HP',
                'availableLanguage' => ['English', 'Hindi'],
            ];
            $node['hasOfferCatalog'] = ['@id' => $catalogId];
        }
        if (in_array('WebSite', $types, true)) {
            $node['potentialAction'] = [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $data['base'] . '/search.php?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ];
        }
        if (in_array('TouristDestination', $types, true)) {
            $coordinates = hs_schema_destination_coordinates((string)($node['name'] ?? $data['destination']));
            if ($coordinates) {
                $node['geo'] = [
                    '@type' => 'GeoCoordinates',
                    'latitude' => $coordinates[0],
                    'longitude' => $coordinates[1],
                ];
            }
        }
    }
    unset($node);

    $graph[] = [
        '@type' => 'Person',
        '@id' => $personId,
        'name' => 'Vikesh Verma',
        'jobTitle' => 'Travel planner',
        'worksFor' => ['@id' => $organizationId],
    ];
    $graph[] = [
        '@type' => 'Place',
        '@id' => $serviceAreaId,
        'name' => 'Himachal Pradesh service area',
        'address' => [
            '@type' => 'PostalAddress',
            'addressRegion' => 'Himachal Pradesh',
            'addressCountry' => 'IN',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 31.1048,
            'longitude' => 77.1734,
        ],
    ];
    $graph[] = [
        '@type' => 'OfferCatalog',
        '@id' => $catalogId,
        'name' => 'Himachal Stay travel services',
        'itemListElement' => [
            hs_schema_catalog_offer('Himachal tour packages', 'TouristTrip', 6999, $data),
            hs_schema_catalog_offer('Himachal taxi booking', 'Service', 2000, $data),
            hs_schema_catalog_offer('Partner hotel booking', 'Service', 1000, $data),
            hs_schema_catalog_offer('Outdoor accessory rental', 'Product', 600, $data),
        ],
    ];

    if ($data['page_type'] === 'tour') {
        $reviews = hs_schema_approved_tour_reviews((string)($data['query']['tour'] ?? ''));
        if ($reviews) {
            $average = round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1);
            foreach ($graph as &$node) {
                if (!in_array('TouristTrip', (array)($node['@type'] ?? []), true)) continue;
                $node['aggregateRating'] = [
                    '@type' => 'AggregateRating',
                    'ratingValue' => $average,
                    'reviewCount' => count($reviews),
                    'bestRating' => 5,
                    'worstRating' => 1,
                ];
                $node['review'] = array_map(static fn(array $review): array => [
                    '@type' => 'Review',
                    'author' => ['@type' => 'Person', 'name' => $review['name']],
                    'datePublished' => $review['date'],
                    'reviewBody' => $review['text'],
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => $review['rating'],
                        'bestRating' => 5,
                        'worstRating' => 1,
                    ],
                ], $reviews);
            }
            unset($node);
        }
    }

    $video = hs_schema_visible_video($html, $data);
    if ($video) $graph[] = $video;

    $schema['@graph'] = hs_schema_remove_nulls($graph);
    return $schema;
}

function hs_schema_catalog_offer(string $name, string $type, int $price, array $data): array
{
    return [
        '@type' => 'Offer',
        'price' => (string)$price,
        'priceCurrency' => 'INR',
        'availability' => 'https://schema.org/InStock',
        'validFrom' => date('Y-01-01'),
        'validThrough' => date('Y-12-31'),
        'itemOffered' => [
            '@type' => $type,
            'name' => $name,
            'url' => $data['base'] . match ($type) {
                'TouristTrip' => '/tour-category.php?cat=all-tour-packages',
                'Product' => '/#rentals',
                default => str_contains(strtolower($name), 'taxi')
                    ? '/tour-category.php?cat=taxi-booking'
                    : '/#booking-search',
            },
        ],
    ];
}

function hs_schema_destination_coordinates(string $name): ?array
{
    $locations = [
        'shimla' => [31.1048, 77.1734],
        'manali' => [32.2432, 77.1892],
        'dharamshala' => [32.2190, 76.3234],
        'kinnaur' => [31.6050, 78.4752],
        'spiti valley' => [32.2461, 78.0349],
        'dalhousie' => [32.5387, 75.9710],
        'chitkul' => [31.3518, 78.4365],
    ];
    $lower = strtolower($name);
    foreach ($locations as $key => $coordinates) {
        if (str_contains($lower, $key)) return $coordinates;
    }
    return null;
}

function hs_schema_approved_tour_reviews(string $slug): array
{
    if ($slug === '') return [];
    try {
        require_once __DIR__ . '/bootstrap.php';
        require_once __DIR__ . '/tour-review-schema-v2.php';
        hs_ensure_tour_review_schema();
        $stmt = hs_db()->prepare(
            "SELECT customer_name,overall_rating,review_text,DATE(created_at) AS review_date
             FROM tour_reviews
             WHERE tour_slug=? AND status='approved'
             ORDER BY created_at DESC LIMIT 20"
        );
        $stmt->execute([$slug]);
        return array_map(static fn(array $row): array => [
            'name' => (string)$row['customer_name'],
            'rating' => (int)$row['overall_rating'],
            'text' => (string)$row['review_text'],
            'date' => (string)$row['review_date'],
        ], $stmt->fetchAll());
    } catch (Throwable) {
        return [];
    }
}

function hs_schema_visible_video(string $html, array $data): ?array
{
    $contentUrl = '';
    if (preg_match('/<video[^>]+src=["\']([^"\']+)/i', $html, $match)) {
        $contentUrl = hs_schema_absolute_url((string)$match[1], $data['base']);
    } elseif (preg_match('/<iframe[^>]+src=["\']([^"\']*(?:youtube|vimeo)[^"\']*)/i', $html, $match)) {
        $contentUrl = (string)$match[1];
    }
    if ($contentUrl === '') return null;
    return [
        '@type' => 'VideoObject',
        '@id' => $data['url'] . '#video',
        'name' => $data['name'],
        'description' => $data['description'],
        'thumbnailUrl' => $data['image'] ?: null,
        'contentUrl' => $contentUrl,
        'uploadDate' => date('Y-m-d'),
    ];
}

function hs_schema_inject_html_v5(string $html): string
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
    $json = json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json)) return $html;
    $injection = '<script id="hs-jsonld" type="application/ld+json">' . $json . '</script>' .
        '<script src="/assets/js/schema-generator-v1.js?v=20260705-01" defer></script>';
    return preg_replace('/<\/head>/i', $injection . '</head>', $html, 1) ?? $html;
}
