<?php
declare(strict_types=1);

function hs_schema_generate(string $pageType, array $data): array
{
    $url = (string)$data['url'];
    $base = (string)$data['base'];
    $name = (string)$data['name'];
    $description = (string)$data['description'];
    $image = (string)$data['image'];
    $organizationId = $base . '/#organization';
    $websiteId = $base . '/#website';
    $webpageId = $url . '#webpage';

    $graph = [
        [
            '@type' => ['TravelAgency', 'Organization', 'LocalBusiness'],
            '@id' => $organizationId,
            'name' => 'Himachal Stay',
            'url' => $base . '/',
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => $base . '/#logo',
                'url' => 'https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png',
                'contentUrl' => 'https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png',
                'caption' => 'Himachal Stay',
            ],
            'image' => ['@id' => $base . '/#logo'],
            'email' => 'info@himachalstay.in',
            'telephone' => '+91-9816075319',
            'priceRange' => '₹₹',
            'currenciesAccepted' => 'INR',
            'paymentAccepted' => 'UPI, bank transfer, cash',
            'areaServed' => [
                '@type' => 'State',
                'name' => 'Himachal Pradesh',
                'containedInPlace' => ['@type' => 'Country', 'name' => 'India'],
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressRegion' => 'Himachal Pradesh',
                'addressCountry' => 'IN',
            ],
            'knowsAbout' => [
                'Himachal Pradesh tour packages', 'Taxi booking', 'Hotel booking',
                'Travel itineraries', 'Rental accessories', 'Destination guides',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $websiteId,
            'url' => $base . '/',
            'name' => 'Himachal Stay',
            'publisher' => ['@id' => $organizationId],
            'inLanguage' => 'en-IN',
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => $base . '/?s={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ];

    $pageSchema = [
        '@type' => hs_schema_page_types($pageType),
        '@id' => $webpageId,
        'url' => $url,
        'name' => $name,
        'description' => $description,
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $organizationId],
        'inLanguage' => 'en-IN',
    ];
    if ($image !== '') {
        $pageSchema['primaryImageOfPage'] = ['@id' => $url . '#primaryimage'];
        $graph[] = [
            '@type' => 'ImageObject',
            '@id' => $url . '#primaryimage',
            'url' => $image,
            'contentUrl' => $image,
            'caption' => $name,
        ];
    }
    $graph[] = $pageSchema;

    if ($pageType !== 'home') {
        $graph[] = hs_schema_breadcrumb($data, $webpageId);
    }

    $offer = hs_schema_offer($data, $organizationId);
    $aggregateOffer = hs_schema_aggregate_offer($data);

    if ($pageType === 'tour') {
        $destination = hs_schema_destination_name($data);
        $graph[] = [
            '@type' => 'TouristTrip',
            '@id' => $url . '#trip',
            'name' => $name,
            'description' => $description,
            'image' => $image ?: null,
            'touristType' => ['Family travellers', 'Couples', 'Groups'],
            'provider' => ['@id' => $organizationId],
            'itinerary' => [
                '@type' => 'ItemList',
                'name' => $destination . ' itinerary',
                'itemListElement' => hs_schema_itinerary_items($data),
            ],
            'offers' => $offer,
            'mainEntityOfPage' => ['@id' => $webpageId],
        ];
        $graph[] = [
            '@type' => 'TouristDestination',
            '@id' => $url . '#destination',
            'name' => $destination,
            'description' => 'Tour destination in Himachal Pradesh, India.',
            'touristType' => ['Sightseeing', 'Nature', 'Culture', 'Adventure'],
            'includedInDataCatalog' => ['@id' => $websiteId],
        ];
        $graph[] = hs_schema_faq_node($url, hs_schema_tour_faq($destination));
    } elseif ($pageType === 'tour_listing') {
        $graph[] = hs_schema_item_list($data, 'Tour packages', $aggregateOffer);
    } elseif (in_array($pageType, ['taxi', 'taxi_listing'], true)) {
        $city = hs_schema_destination_name($data);
        $graph[] = [
            '@type' => 'Service',
            '@id' => $url . '#taxi-service',
            'name' => $name,
            'serviceType' => 'Taxi booking and cab rental',
            'description' => $description,
            'provider' => ['@id' => $organizationId],
            'areaServed' => [
                '@type' => 'AdministrativeArea',
                'name' => $city === 'Himachal Pradesh' ? $city : $city . ', Himachal Pradesh',
            ],
            'offers' => $pageType === 'taxi_listing' ? $aggregateOffer : $offer,
            'mainEntityOfPage' => ['@id' => $webpageId],
        ];
        if ($pageType === 'taxi_listing') {
            $graph[] = hs_schema_item_list($data, 'Taxi services', $aggregateOffer);
        }
        $graph[] = hs_schema_faq_node($url, hs_schema_taxi_faq($city));
    } elseif ($pageType === 'hotel') {
        $graph[] = [
            '@type' => ['Hotel', 'LodgingBusiness'],
            '@id' => $url . '#hotel',
            'name' => $name,
            'description' => $description,
            'image' => $image ?: null,
            'address' => [
                '@type' => 'PostalAddress',
                'addressRegion' => 'Himachal Pradesh',
                'addressCountry' => 'IN',
            ],
            'offers' => $offer,
            'mainEntityOfPage' => ['@id' => $webpageId],
        ];
    } elseif ($pageType === 'hotel_listing') {
        $graph[] = [
            '@type' => 'Service',
            '@id' => $url . '#hotel-booking-service',
            'name' => 'Partner hotel booking service',
            'provider' => ['@id' => $organizationId],
            'areaServed' => 'Himachal Pradesh',
            'offers' => $aggregateOffer,
        ];
        $graph[] = hs_schema_item_list($data, 'Partner hotel offers', $aggregateOffer);
    } elseif ($pageType === 'rental') {
        $graph[] = [
            '@type' => 'Product',
            '@id' => $url . '#rental-product',
            'name' => $name,
            'description' => $description,
            'brand' => ['@id' => $organizationId],
            'offers' => $offer,
        ];
    } elseif ($pageType === 'blog') {
        $graph[] = [
            '@type' => ['BlogPosting', 'Article'],
            '@id' => $url . '#article',
            'headline' => $name,
            'description' => $description,
            'image' => $image ?: null,
            'mainEntityOfPage' => ['@id' => $webpageId],
            'author' => ['@id' => $organizationId],
            'publisher' => ['@id' => $organizationId],
            'inLanguage' => 'en-IN',
        ];
    } elseif ($pageType === 'glossary') {
        $graph[] = [
            '@type' => 'DefinedTerm',
            '@id' => $url . '#term',
            'name' => hs_schema_clean_title($name),
            'description' => $description,
            'url' => $url,
            'inDefinedTermSet' => [
                '@type' => 'DefinedTermSet',
                '@id' => $base . '/glossary/#termset',
                'name' => 'Himachal Stay Travel Glossary',
                'url' => $base . '/glossary/',
            ],
        ];
    } elseif ($pageType === 'destination') {
        $graph[] = [
            '@type' => 'TouristDestination',
            '@id' => $url . '#destination',
            'name' => hs_schema_destination_name($data),
            'description' => $description,
            'image' => $image ?: null,
            'touristType' => ['Families', 'Couples', 'Groups', 'Adventure travellers'],
            'includesAttraction' => hs_schema_attractions($data),
        ];
    } elseif (str_ends_with($pageType, '_listing') || $pageType === 'content_listing') {
        $graph[] = hs_schema_item_list($data, $name, $aggregateOffer);
    }

    return ['@context' => 'https://schema.org', '@graph' => hs_schema_remove_nulls($graph)];
}

function hs_schema_inject_html(string $html): string
{
    if ($html === '' || stripos($html, '</head>') === false || stripos($html, '<html') === false) {
        return $html;
    }
    if (stripos($html, 'id="hs-jsonld"') !== false) {
        return $html;
    }
    $data = hs_schema_page_data($html);
    $schema = hs_schema_generate($data['page_type'], $data);
    $json = json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json)) {
        return $html;
    }
    $injection = '<script id="hs-jsonld" type="application/ld+json">' . $json . '</script>' .
        '<script src="/assets/js/schema-generator-v1.js?v=20260705-01" defer></script>';
    return preg_replace('/<\/head>/i', $injection . '</head>', $html, 1) ?? $html;
}

function hs_schema_page_data(string $html): array
{
    $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    $path = (string)(parse_url($uri, PHP_URL_PATH) ?: '/');
    $host = (string)($_SERVER['HTTP_HOST'] ?? 'himachalstay.in');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $base = $scheme . '://' . $host;
    $url = $base . $uri;
    $pageType = hs_schema_detect_page_type($path, $_GET);
    $title = hs_schema_match($html, '/<title[^>]*>(.*?)<\/title>/is');
    $h1 = hs_schema_match($html, '/<h1[^>]*>(.*?)<\/h1>/is');
    $name = hs_schema_plain($h1 !== '' ? $h1 : $title);
    if ($name === '') $name = 'Himachal Stay';
    $description = hs_schema_match($html, '/<meta[^>]+name=["\']description["\'][^>]+content=["\']([^"\']+)/i');
    if ($description === '') {
        $description = hs_schema_match($html, '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+name=["\']description["\']/i');
    }
    if ($description === '') {
        $description = hs_schema_plain(hs_schema_match($html, '/<p[^>]*>(.*?)<\/p>/is'));
    }
    $description = mb_strimwidth($description ?: 'Plan Himachal tours, taxis, hotels and travel services with Himachal Stay.', 0, 300, '…');
    $image = hs_schema_match($html, '/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)/i');
    if ($image === '') $image = hs_schema_match($html, '/<img[^>]+src=["\']([^"\']+)/i');
    $image = hs_schema_absolute_url($image, $base);
    $prices = hs_schema_prices($html);
    $destination = (string)($_GET['destination'] ?? '');
    if ($destination === '') {
        foreach (['Shimla','Manali','Dharamshala','Kinnaur','Spiti','Dalhousie','Chitkul','Kaza'] as $candidate) {
            if (stripos($name . ' ' . $description, $candidate) !== false) {
                $destination = $candidate === 'Spiti' || $candidate === 'Kaza' ? 'Spiti Valley' : $candidate;
                break;
            }
        }
    }
    return [
        'page_type' => $pageType,
        'url' => $url,
        'base' => $base,
        'path' => $path,
        'name' => $name,
        'description' => $description,
        'image' => $image,
        'prices' => $prices,
        'destination' => $destination ?: 'Himachal Pradesh',
        'query' => $_GET,
        'headings' => hs_schema_all_matches($html, '/<h[23][^>]*>(.*?)<\/h[23]>/is'),
        'links' => hs_schema_all_matches($html, '/<a[^>]*>(.*?)<\/a>/is'),
    ];
}

function hs_schema_detect_page_type(string $path, array $query): string
{
    $lower = strtolower($path);
    if ($lower === '/' || str_ends_with($lower, '/index.php')) return 'home';
    if (str_contains($lower, 'tour-details.php') || preg_match('#/tours?/#', $lower)) {
        return str_starts_with((string)($query['tour'] ?? ''), 'taxi') ? 'taxi' : 'tour';
    }
    if (str_contains($lower, 'tour-category.php')) {
        $category = strtolower((string)($query['cat'] ?? ''));
        if (str_starts_with($category, 'taxi')) return 'taxi_listing';
        if (str_contains($category, 'hotel')) return 'hotel_listing';
        if (str_contains($category, 'rental')) return 'rental_listing';
        return 'tour_listing';
    }
    if (str_contains($lower, 'hotel-details') || preg_match('#/hotels/[^/]+#', $lower)) return 'hotel';
    if (str_contains($lower, 'hotel')) return 'hotel_listing';
    if (str_contains($lower, 'rental')) return 'rental';
    if (str_contains($lower, 'blog-details') || preg_match('#/blog/[^/]+#', $lower)) return 'blog';
    if (str_contains($lower, 'blog') || str_contains($lower, 'web-stories')) return 'content_listing';
    if (preg_match('#/glossary/[^/]+/?$#', $lower)) return 'glossary';
    if (str_contains($lower, 'glossary')) return 'glossary_listing';
    if (str_contains($lower, 'destination-details') || preg_match('#/destinations/[^/]+#', $lower)) return 'destination';
    if (str_contains($lower, 'destinations')) return 'destination_listing';
    if (str_contains($lower, 'contact')) return 'contact';
    if (str_contains($lower, 'about')) return 'about';
    return 'page';
}

function hs_schema_page_types(string $pageType): array|string
{
    return match ($pageType) {
        'home' => 'WebPage',
        'contact' => ['WebPage', 'ContactPage'],
        'about' => ['WebPage', 'AboutPage'],
        'tour_listing','taxi_listing','hotel_listing','rental_listing','destination_listing','glossary_listing','content_listing'
            => ['WebPage', 'CollectionPage'],
        default => 'WebPage',
    };
}

function hs_schema_offer(array $data, string $organizationId): array
{
    $prices = $data['prices'];
    $price = $prices[0] ?? hs_schema_default_price($data['page_type']);
    $old = count($prices) > 1 ? max($prices) : 0;
    $discount = $old > $price;
    return [
        '@type' => 'Offer',
        'url' => $data['url'],
        'price' => number_format((float)$price, 0, '.', ''),
        'priceCurrency' => 'INR',
        'availability' => 'https://schema.org/InStock',
        'validFrom' => date('Y-01-01'),
        'validThrough' => date('Y-12-31'),
        'description' => $discount ? 'Discounted travel offer available' : 'Starting price; final quotation depends on dates and availability.',
        'seller' => ['@id' => $organizationId],
    ];
}

function hs_schema_aggregate_offer(array $data): array
{
    $prices = $data['prices'] ?: [hs_schema_default_price($data['page_type'])];
    return [
        '@type' => 'AggregateOffer',
        'url' => $data['url'],
        'priceCurrency' => 'INR',
        'lowPrice' => number_format((float)min($prices), 0, '.', ''),
        'highPrice' => number_format((float)max($prices), 0, '.', ''),
        'offerCount' => max(1, count($prices)),
        'availability' => 'https://schema.org/InStock',
        'validFrom' => date('Y-01-01'),
        'validThrough' => date('Y-12-31'),
    ];
}

function hs_schema_item_list(array $data, string $label, array $aggregateOffer): array
{
    $items = [];
    $names = array_values(array_unique(array_filter(array_map('hs_schema_plain', $data['headings']))));
    foreach (array_slice($names, 0, 12) as $index => $name) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $name,
            'url' => $data['url'],
        ];
    }
    if (!$items) {
        $items[] = ['@type' => 'ListItem', 'position' => 1, 'name' => $data['name'], 'url' => $data['url']];
    }
    return [
        '@type' => 'ItemList',
        '@id' => $data['url'] . '#itemlist',
        'name' => $label,
        'numberOfItems' => count($items),
        'itemListElement' => $items,
        'offers' => $aggregateOffer,
    ];
}

function hs_schema_breadcrumb(array $data, string $webpageId): array
{
    $items = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $data['base'] . '/'],
    ];
    $section = match ($data['page_type']) {
        'tour','tour_listing' => ['Tour Packages', $data['base'] . '/tour-category.php?cat=all-tour-packages'],
        'taxi','taxi_listing' => ['Taxi Booking', $data['base'] . '/tour-category.php?cat=taxi-booking'],
        'blog','content_listing' => ['Travel Blog', $data['base'] . '/blog.php'],
        'glossary','glossary_listing' => ['Travel Glossary', $data['base'] . '/glossary/'],
        'destination','destination_listing' => ['Destinations', $data['base'] . '/destinations.php'],
        default => null,
    };
    if ($section && $section[1] !== $data['url']) {
        $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $section[0], 'item' => $section[1]];
    }
    $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $data['name'], 'item' => $data['url']];
    return [
        '@type' => 'BreadcrumbList',
        '@id' => $data['url'] . '#breadcrumb',
        'itemListElement' => $items,
        'about' => ['@id' => $webpageId],
    ];
}

function hs_schema_faq_node(string $url, array $faq): array
{
    return [
        '@type' => 'FAQPage',
        '@id' => $url . '#faq',
        'mainEntity' => array_map(static fn($item) => [
            '@type' => 'Question',
            'name' => $item[0],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item[1]],
        ], $faq),
    ];
}

function hs_schema_taxi_faq(string $city): array
{
    return [
        ["Which taxi types are available in $city?", 'Sedan, Ertiga, Innova Crysta, Tempo Traveller and 4x4 SUV options are available subject to route and date.'],
        ["Can I book one-way and round-trip taxis from $city?", 'Yes. One-way, round-trip, local rental, road-trip and local-transfer bookings are available.'],
        ["How is the $city taxi fare calculated?", 'The estimate uses route distance, trip type, number of days and cab category. Tolls, parking, permits and seasonal charges are confirmed separately.'],
        ['Is advance payment available?', 'After availability is confirmed, the offered advance option can be used to reserve the taxi.'],
    ];
}

function hs_schema_tour_faq(string $destination): array
{
    return [
        ["Can the $destination tour be customised?", 'Yes. Travel dates, hotels, vehicle, meals, sightseeing and activities can be customised.'],
        ['Is the displayed package price final?', 'The displayed amount is a starting estimate. Final price depends on dates, availability, group size and confirmed inclusions.'],
        ['How do I confirm the tour?', 'Submit the booking form and the Himachal Stay team will verify availability before sharing the confirmation and payment options.'],
    ];
}

function hs_schema_itinerary_items(array $data): array
{
    $items = [];
    $headings = array_values(array_filter(array_map('hs_schema_plain', $data['headings']), static fn($heading) => preg_match('/day[-\s]*\d+/i', $heading)));
    foreach (array_slice($headings, 0, 12) as $index => $heading) {
        $items[] = ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $heading];
    }
    if (!$items) $items[] = ['@type' => 'ListItem', 'position' => 1, 'name' => $data['destination'] . ' sightseeing'];
    return $items;
}

function hs_schema_attractions(array $data): array
{
    $names = array_values(array_unique(array_filter(array_map('hs_schema_plain', $data['headings']))));
    return array_map(static fn($name) => ['@type' => 'TouristAttraction', 'name' => $name], array_slice($names, 0, 8));
}

function hs_schema_destination_name(array $data): string
{
    return (string)($data['destination'] ?: 'Himachal Pradesh');
}

function hs_schema_default_price(string $pageType): int
{
    return match ($pageType) {
        'taxi','taxi_listing' => 2000,
        'hotel','hotel_listing' => 1000,
        'rental','rental_listing' => 600,
        default => 6999,
    };
}

function hs_schema_prices(string $html): array
{
    preg_match_all('/₹\s*([0-9][0-9,]*(?:\.[0-9]{1,2})?)/u', $html, $matches);
    $prices = [];
    foreach ($matches[1] ?? [] as $raw) {
        $price = (float)str_replace(',', '', $raw);
        if ($price > 0 && $price <= 10000000) $prices[] = $price;
    }
    return array_values(array_unique($prices));
}

function hs_schema_match(string $html, string $pattern): string
{
    return preg_match($pattern, $html, $match) ? html_entity_decode(trim((string)$match[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
}

function hs_schema_all_matches(string $html, string $pattern): array
{
    preg_match_all($pattern, $html, $matches);
    return $matches[1] ?? [];
}

function hs_schema_plain(string $value): string
{
    return trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) ?? '');
}

function hs_schema_clean_title(string $value): string
{
    return trim((string)preg_replace('/\s*\|\s*Himachal Stay.*$/i', '', $value));
}

function hs_schema_absolute_url(string $url, string $base): string
{
    if ($url === '') return '';
    if (preg_match('#^https?://#i', $url)) return $url;
    return rtrim($base, '/') . '/' . ltrim($url, '/');
}

function hs_schema_remove_nulls(array $value): array
{
    foreach ($value as $key => $item) {
        if (is_array($item)) $value[$key] = hs_schema_remove_nulls($item);
        if ($item === null || $item === '' || (is_array($item) && $item === [])) unset($value[$key]);
    }
    return $value;
}
