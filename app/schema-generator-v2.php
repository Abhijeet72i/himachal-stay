<?php
declare(strict_types=1);
require_once __DIR__ . '/schema-generator-v1.php';

function hs_schema_refine(array $schema, array $data): array
{
    $graph = $schema['@graph'] ?? [];
    $detachedOffers = [];
    foreach ($graph as &$node) {
        $types = (array)($node['@type'] ?? []);
        if (in_array('WebSite', $types, true)) {
            unset($node['potentialAction']);
        }
        if (in_array('TouristDestination', $types, true)) {
            unset($node['includedInDataCatalog']);
        }
        if (in_array('ItemList', $types, true) && isset($node['offers']) && is_array($node['offers'])) {
            $offer = $node['offers'];
            unset($node['offers']);
            $offer['@id'] = $data['url'] . '#aggregate-offer';
            $detachedOffers[] = $offer;
        }
    }
    unset($node);
    foreach ($detachedOffers as $offer) {
        $graph[] = $offer;
    }
    $schema['@graph'] = hs_schema_remove_nulls($graph);
    return $schema;
}

function hs_schema_inject_html_v2(string $html): string
{
    if ($html === '' || stripos($html, '</head>') === false || stripos($html, '<html') === false) {
        return $html;
    }
    if (stripos($html, 'id="hs-jsonld"') !== false) {
        return $html;
    }
    $data = hs_schema_page_data($html);
    $schema = hs_schema_refine(hs_schema_generate($data['page_type'], $data), $data);
    $json = json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json)) return $html;
    $injection = '<script id="hs-jsonld" type="application/ld+json">' . $json . '</script>' .
        '<script src="/assets/js/schema-generator-v1.js?v=20260705-01" defer></script>';
    return preg_replace('/<\/head>/i', $injection . '</head>', $html, 1) ?? $html;
}
