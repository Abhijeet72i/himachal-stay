<?php
declare(strict_types=1);
require_once __DIR__ . '/schema-generator-v2.php';

function hs_schema_refine_v3(array $schema, array $data): array
{
    $schema = hs_schema_refine($schema, $data);
    $nonCommercialListings = ['content_listing', 'glossary_listing', 'destination_listing'];
    if (in_array($data['page_type'], $nonCommercialListings, true)) {
        $schema['@graph'] = array_values(array_filter(
            $schema['@graph'] ?? [],
            static fn(array $node): bool => !in_array('AggregateOffer', (array)($node['@type'] ?? []), true)
        ));
    }
    return $schema;
}

function hs_schema_inject_html_v3(string $html): string
{
    if ($html === '' || stripos($html, '</head>') === false || stripos($html, '<html') === false) return $html;
    if (stripos($html, 'id="hs-jsonld"') !== false) return $html;
    $data = hs_schema_page_data($html);
    $schema = hs_schema_refine_v3(hs_schema_generate($data['page_type'], $data), $data);
    $json = json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json)) return $html;
    $injection = '<script id="hs-jsonld" type="application/ld+json">' . $json . '</script>' .
        '<script src="/assets/js/schema-generator-v1.js?v=20260705-01" defer></script>';
    return preg_replace('/<\/head>/i', $injection . '</head>', $html, 1) ?? $html;
}
