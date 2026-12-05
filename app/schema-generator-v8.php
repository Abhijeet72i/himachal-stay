<?php
declare(strict_types=1);

// Load configuration in global scope before schema callbacks run. Loading
// bootstrap from inside a callback leaves $hsConfig scoped to that function,
// which causes database warnings and prevents review schema from being built.
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/schema-generator-v7.php';

function hs_schema_inject_html_v8(string $html): string
{
    return hs_schema_inject_html_v7($html);
}

