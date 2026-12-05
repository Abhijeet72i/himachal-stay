<?php
declare(strict_types=1);

$pathV47 = (string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?? '/');
if (
    PHP_SAPI !== 'cli' &&
    in_array($pathV47, ['/custom-himachal-itinerary', '/custom-himachal-itinerary/'], true)
) {
    ob_start(static function (string $html): string {
        if (str_contains($html, 'sitewide-booking-calendar-v15.js')) return $html;
        $assets = '<link rel="stylesheet" href="/assets/css/sitewide-booking-calendar-v14.css?v=20260705-02">' .
            '<script src="/assets/js/sitewide-booking-calendar-v15.js?v=20260705-02"></script>';
        return str_replace('</body>', $assets . '</body>', $html);
    });
}

require __DIR__ . '/admin-router-v46.php';

