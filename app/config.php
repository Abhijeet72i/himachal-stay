<?php
declare(strict_types=1);

$config = [
    'db' => [
        'host' => getenv('HS_DB_HOST') ?: '127.0.0.1',
        'port' => getenv('HS_DB_PORT') ?: '3306',
        'name' => getenv('HS_DB_NAME') ?: 'himachalstay_admin',
        'user' => getenv('HS_DB_USER') ?: 'root',
        'pass' => getenv('HS_DB_PASS') ?: '',
    ],
    'app' => [
        'name' => 'Himachal Stay Control Center',
        'timezone' => 'Asia/Kolkata',
        'session_name' => 'hs_admin_session',
    ],
    'cms' => [
        'provider' => getenv('HS_CMS_PROVIDER') ?: 'wordpress',
        'enabled' => (getenv('HS_CMS_ENABLED') ?: '1') !== '0',
        'base_url' => rtrim(getenv('HS_WORDPRESS_URL') ?: 'https://himachalstay.in', '/'),
        'wp_admin_url' => rtrim(getenv('HS_WORDPRESS_ADMIN_URL') ?: 'https://himachalstay.in/wp-admin/', '/') . '/',
        'cache_seconds' => (int)(getenv('HS_CMS_CACHE_SECONDS') ?: 900),
        'request_timeout' => (int)(getenv('HS_CMS_TIMEOUT') ?: 12),
    ],
];

if (file_exists(__DIR__ . '/config.local.php')) {
    $localConfig = require __DIR__ . '/config.local.php';
    if (is_array($localConfig)) {
        $config = array_replace_recursive($config, $localConfig);
    }
}

return $config;
