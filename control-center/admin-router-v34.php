<?php
declare(strict_types=1);

$uriV34 = (string)($_SERVER['REQUEST_URI'] ?? '');
if (
    PHP_SAPI !== 'cli' &&
    !str_starts_with($uriV34, '/control-center/') &&
    !str_starts_with($uriV34, '/api/')
) {
    ob_start(static function (string $html): string {
        return str_replace(
            [
                'href="https://himachalstay.in/glossary/"',
                "href='https://himachalstay.in/glossary/'",
            ],
            [
                'href="/glossary/"',
                "href='/glossary/'",
            ],
            $html
        );
    });
}

require __DIR__ . '/admin-router-v33.php';
