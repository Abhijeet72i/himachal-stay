<?php
declare(strict_types=1);

function hs_schema_add_visible_event_v8(string $html): string
{
    if (
        !preg_match('/<[^>]+data-schema-event[^>]+data-event-name=["\']([^"\']+)["\'][^>]*>/i', $html, $eventMatch) ||
        !preg_match('/data-event-start=["\']([^"\']+)["\']/i', $eventMatch[0], $startMatch)
    ) {
        return $html;
    }
    if (!preg_match('/(?s)<script id="hs-jsonld" type="application\/ld\+json">(.*?)<\/script>/', $html, $schemaMatch)) {
        return $html;
    }
    $schema = json_decode(html_entity_decode($schemaMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
    if (!is_array($schema) || !isset($schema['@graph'])) return $html;
    $event = [
        '@type' => 'Event',
        '@id' => ((string)($_SERVER['REQUEST_URI'] ?? '/')) . '#event',
        'name' => html_entity_decode((string)$eventMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'startDate' => (string)$startMatch[1],
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
    ];
    if (preg_match('/data-event-end=["\']([^"\']+)["\']/i', $eventMatch[0], $endMatch)) {
        $event['endDate'] = (string)$endMatch[1];
    }
    if (preg_match('/data-event-location=["\']([^"\']+)["\']/i', $eventMatch[0], $locationMatch)) {
        $event['location'] = ['@type' => 'Place', 'name' => (string)$locationMatch[1]];
    }
    $schema['@graph'][] = $event;
    $json = json_encode(
        $schema,
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json)) return $html;
    return str_replace($schemaMatch[0], '<script id="hs-jsonld" type="application/ld+json">' . $json . '</script>', $html);
}
