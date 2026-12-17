<?php

namespace App\Libraries;

use RuntimeException;

class Store
{
    public function prices(array $names): array
    {
        $url = rtrim((string) getenv('TOKO_URL'), '/');
        $token = trim((string) getenv('TOKO_TOKEN'));
        if ($token === '' || !preg_match('~^(https://[A-Za-z0-9.-]+|http://127\.0\.0\.1)(:\d+)?$~D', $url)) {
            throw new RuntimeException('Konfigurasi toko belum lengkap.');
        }

        $response = service('curlrequest')->post($url . '/api/products/batch-prices', [
            'headers' => ['Authorization' => 'Bearer ' . $token, 'Accept' => 'application/json'],
            'json' => ['names' => array_values(array_unique($names))],
            'http_errors' => false,
            'allow_redirects' => false,
            'connect_timeout' => 2,
            'timeout' => 5,
        ]);
        if ($response->getStatusCode() !== 200) {
            throw new RuntimeException('Respons toko gagal.', $response->getStatusCode());
        }
        $body = json_decode($response->getBody(), true, 64, JSON_THROW_ON_ERROR);
        if (!is_array($body['data'] ?? null)) {
            throw new RuntimeException('Data harga tidak valid.');
        }
        $groups = [];
        foreach ($body['data'] as $row) {
            if (!is_string($row['ingredient'] ?? null) || !is_array($row['products'] ?? null)) {
                throw new RuntimeException('Format produk tidak valid.');
            }
            $groups[$row['ingredient']] = $row['products'];
        }
        if (array_diff($names, array_keys($groups))) {
            throw new RuntimeException('Respons toko tidak lengkap.');
        }
        return $groups;
    }
}
