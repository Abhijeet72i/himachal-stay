<?php
declare(strict_types=1);
require_once __DIR__ . '/schema-generator-v6.php';

function hs_schema_inject_html_v7(string $html): string
{
    if ($html === '' || stripos($html, '</head>') === false || stripos($html, '<html') === false) return $html;
    if (stripos($html, 'id="hs-jsonld"') !== false) return $html;
    $data = hs_schema_page_data($html);
    $schema = hs_schema_refine_v3(hs_schema_generate($data['page_type'], $data), $data);
    $visibleFaq = hs_schema_visible_faq($html);
    if ($data['page_type'] !== 'taxi' && $data['page_type'] !== 'taxi_listing') {
        $foundFaq = false;
        foreach ($schema['@graph'] as $index => $node) {
            if (!in_array('FAQPage', (array)($node['@type'] ?? []), true)) continue;
            $foundFaq = true;
            if (!$visibleFaq) unset($schema['@graph'][$index]);
            else $schema['@graph'][$index] = hs_schema_faq_node($data['url'], $visibleFaq);
        }
        $schema['@graph'] = array_values($schema['@graph']);
        if (!$foundFaq && $visibleFaq && $data['page_type'] === 'destination') {
            $schema['@graph'][] = hs_schema_faq_node($data['url'], $visibleFaq);
        }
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
