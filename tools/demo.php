<?php

if (PHP_SAPI !== 'cli') {
    exit;
}

$root = dirname(__DIR__);
$store = dirname($root) . '/api-toko-sembako';
if (!is_file($store . '/vendor/autoload.php')) {
    exit("Butuh proyek api-toko-sembako dengan dependensi Composer di sebelah PaketKu.\n");
}
require $store . '/vendor/autoload.php';
if (!class_exists(Firebase\JWT\JWT::class)) {
    exit("Jalankan composer install di api-toko-sembako terlebih dahulu.\n");
}
foreach ([8090, 8091] as $port) {
    $socket = @stream_socket_server("tcp://127.0.0.1:$port");
    if (!$socket) {
        exit("Port $port sedang digunakan.\n");
    }
    fclose($socket);
}
$db = new SQLite3($root . '/writable/cache/demo.sqlite');
$db->exec('DROP TABLE IF EXISTS products');
$db->exec('CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT, price REAL)');
$insert = $db->prepare('INSERT INTO products (name, price) VALUES (?, ?)');
foreach ([
    'Minyak Goreng 1L' => 18000, 'Gula Pasir 1kg' => 16000, 'Tepung Terigu 1kg' => 12000,
    'Susu Kental Manis' => 11000, 'Mie Instan Goreng' => 3100, 'Kecap Manis 520ml' => 20000,
    'Garam Dapur 250g' => 3500, 'Kopi Bubuk 165g' => 15000, 'Beras Ramos Eceran 1kg' => 15000,
    'Telur Ayam Kiloan 1kg' => 28000, 'Minyak Goreng 2L' => 35000, 'Garam Industri Halus 500g' => 5000,
    'Beras Pandan Wangi 5kg' => 79000, 'Garam Dapur 500g' => 6500,
] as $name => $price) {
    $insert->bindValue(1, $name);
    $insert->bindValue(2, $price, SQLITE3_INTEGER);
    $insert->execute();
}
$db->close();

$key = bin2hex(random_bytes(32));
$token = Firebase\JWT\JWT::encode(['exp' => time() + 86400, 'data' => ['role' => 'resep']], $key, 'HS256');
$password = bin2hex(random_bytes(8));
$servers = [];
register_shutdown_function(static function () use (&$servers) {
    foreach ($servers as $server) {
        if (is_resource($server)) {
            proc_terminate($server);
            proc_close($server);
        }
    }
});
$start = static function (int $port, string $router, array $vars) use ($root, &$servers) {
    $servers[] = proc_open([PHP_BINARY, '-S', '127.0.0.1:' . $port, '-t', 'public', $router],
        [STDIN, STDOUT, STDERR], $pipes, $root, $vars + getenv(), ['bypass_shell' => true]);
};
$start(8091, 'tools/store-router.php', ['PAKET_DEMO_KEY' => $key]);
$start(8090, 'vendor/codeigniter4/framework/system/rewrite.php', [
    'TOKO_URL' => 'http://127.0.0.1:8091', 'TOKO_TOKEN' => $token,
    'ADMIN_PASSWORD_HASH' => password_hash($password, PASSWORD_DEFAULT),
    'PAKET_DEMO' => '1', 'app.baseURL' => 'http://127.0.0.1:8090/',
]);
echo "PaketKu http://127.0.0.1:8090/ • Harga simulasi • Sandi admin sementara: $password\n";
echo "Tekan Enter untuk menghentikan kedua server.\n";
fgets(STDIN);
