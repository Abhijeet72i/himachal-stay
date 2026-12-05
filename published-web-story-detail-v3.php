<?php
declare(strict_types=1);

ob_start();
require __DIR__ . '/published-web-story-detail-v2.php';
$storyHtmlV3 = (string)ob_get_clean();
$storyHtmlV3 = preg_replace(
    '~(<amp-(?:story|img|video|audio)\b[^>]*>)\s*</p>~iu',
    '$1',
    $storyHtmlV3
) ?? $storyHtmlV3;
$storyHtmlV3 = preg_replace(
    '~<p>\s*(</amp-(?:story|img|video|audio)>)~iu',
    '$1',
    $storyHtmlV3
) ?? $storyHtmlV3;
echo $storyHtmlV3;

