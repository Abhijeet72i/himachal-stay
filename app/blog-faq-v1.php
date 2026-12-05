<?php
declare(strict_types=1);

require_once __DIR__ . '/published-content-library-v1.php';

function hs_blog_faq_items_v1(string $slug): array
{
    $post = hs_find_published_content_v1('blog', $slug);
    if (!$post) return [];
    $title = trim((string)$post['title'], " \t\n\r\0\x0B.");
    $category = trim((string)($post['categories'][0] ?? 'Himachal travel'));
    $topic = mb_strlen($title) > 74 ? mb_substr($title, 0, 71) . '…' : $title;
    return [
        [
            'question' => 'What are the main highlights of ' . $topic . '?',
            'answer' => 'This guide covers the key places, local experiences and practical planning points connected with ' . $title . '. Use it as a starting point and confirm current access and availability before travelling.',
        ],
        [
            'question' => 'What is the best time to plan this ' . $category . ' experience?',
            'answer' => 'The best season depends on weather, road conditions and the experience you want. Spring and autumn are generally comfortable, summer is popular for high-altitude routes, and winter travel should be planned with local weather guidance.',
        ],
        [
            'question' => 'How many days should I keep for this trip?',
            'answer' => 'A short visit may fit into two or three days, while a relaxed itinerary with nearby attractions usually needs four to seven days. Travel time, altitude and road conditions should be included in your plan.',
        ],
        [
            'question' => 'What should I carry for this Himachal journey?',
            'answer' => 'Carry a valid photo ID, weather-appropriate layers, comfortable footwear, personal medicines, sun protection, a reusable water bottle and offline copies of important booking details.',
        ],
        [
            'question' => 'Can Himachal Stay customise this itinerary for me?',
            'answer' => 'Yes. Himachal Stay can customise the route around your dates, budget, group size, hotel preference, vehicle and places you want to include or avoid.',
        ],
    ];
}

function hs_blog_faq_render_v1(string $slug): string
{
    $items = hs_blog_faq_items_v1($slug);
    if (!$items) return '';
    $html = '<section class="gb-faq" id="blogFaq"><h2>Frequently Asked Questions</h2><div class="gb-faq-list">';
    foreach ($items as $item) {
        $html .= '<details><summary>' . htmlspecialchars($item['question'], ENT_QUOTES, 'UTF-8') .
            '<span aria-hidden="true"></span></summary><p>' .
            htmlspecialchars($item['answer'], ENT_QUOTES, 'UTF-8') . '</p></details>';
    }
    $html .= '</div></section>';
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn(array $item): array => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['answer']],
        ], $items),
    ];
    $html .= '<script type="application/ld+json">' .
        json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    return $html;
}
