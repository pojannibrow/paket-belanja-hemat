<?php
// Only for the local integration demo. Run the sibling CI4 endpoint on an isolated fixture.
if (PHP_SAPI !== 'cli-server' || !getenv('PAKET_DEMO_KEY') || $_SERVER['REMOTE_ADDR'] !== '127.0.0.1'
    || $_SERVER['REQUEST_URI'] !== '/api/products/batch-prices' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(404);
    exit;
}

foreach ([
    'CI_ENVIRONMENT' => 'production',
    'app.baseURL' => 'http://127.0.0.1:8091/',
    'JWT_SECRET_KEY' => getenv('PAKET_DEMO_KEY'),
    'database.default.DBDriver' => 'SQLite3',
    'database.default.database' => __DIR__ . '/../writable/cache/demo.sqlite',
    'database.default.charset' => 'utf8',
] as $key => $value) {
    putenv($key . '=' . $value);
    $_SERVER[$key] = $_ENV[$key] = $value;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require dirname(__DIR__, 2) . '/api-toko-sembako/public/index.php';
