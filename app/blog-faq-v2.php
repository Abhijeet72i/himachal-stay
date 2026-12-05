<?php
declare(strict_types=1);

require_once __DIR__ . '/published-content-library-v1.php';

function hs_blog_authored_faq_items_v2(string $slug): array
{
    $post = hs_find_published_content_v1('blog', $slug);
    if (!$post || trim((string)$post['content_html']) === '') return [];
    $dom = new DOMDocument('1.0', 'UTF-8');
    $previous = libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8"?><div id="hsArticle">' . $post['content_html'] . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $xpath = new DOMXPath($dom);
    $headings = $xpath->query('//*[@id="hsArticle"]//h2 | //*[@id="hsArticle"]//h3 | //*[@id="hsArticle"]//h4 | //*[@id="hsArticle"]//h5');
    if (!$headings) return [];
    $items = [];
    foreach ($headings as $heading) {
        $question = trim(preg_replace('/\s+/u', ' ', $heading->textContent));
        if ($question === '' || !str_contains($question, '?')) continue;
        $parts = [];
        for ($node = $heading->nextSibling; $node; $node = $node->nextSibling) {
            if ($node instanceof DOMElement && preg_match('/^h[2-6]$/i', $node->tagName)) break;
            if (!($node instanceof DOMElement) || !in_array(strtolower($node->tagName), ['p','ul','ol','blockquote'], true)) continue;
            $text = trim(preg_replace('/\s+/u', ' ', $node->textContent));
            if ($text !== '') $parts[] = $text;
            if (mb_strlen(implode(' ', $parts)) >= 420) break;
        }
        $answer = trim(implode(' ', $parts));
        if (mb_strlen($answer) < 25) continue;
        $answer = mb_strlen($answer) > 650 ? rtrim(mb_substr($answer, 0, 647)) . '…' : $answer;
        $key = mb_strtolower($question);
        if (!isset($items[$key])) $items[$key] = ['question'=>$question,'answer'=>$answer];
        if (count($items) >= 5) break;
    }
    return array_values($items);
}

function hs_blog_faq_render_v2(string $slug): string
{
    $items = hs_blog_authored_faq_items_v2($slug);
    if (!$items) return '';
    $html = '<section class="gb-faq" id="blogFaq"><h2>Frequently Asked Questions</h2><div class="gb-faq-list">';
    foreach ($items as $item) {
        $html .= '<details><summary>' . htmlspecialchars($item['question'], ENT_QUOTES, 'UTF-8') .
            '<span aria-hidden="true"></span></summary><p>' . htmlspecialchars($item['answer'], ENT_QUOTES, 'UTF-8') . '</p></details>';
    }
    $html .= '</div></section>';
    $schema = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(static fn(array $item):array=>[
        '@type'=>'Question','name'=>$item['question'],'acceptedAnswer'=>['@type'=>'Answer','text'=>$item['answer']],
    ],$items)];
    return $html . '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
