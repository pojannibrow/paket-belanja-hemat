<?php

namespace App\Libraries;

class Estimator
{
    public function calculate(array $items, array $groups): array
    {
        $subtotal = $missing = 0;
        foreach ($items as &$item) {
            $options = [];
            foreach ($groups[$item['name']] ?? [] as $product) {
                $name = $product['name'] ?? null;
                $price = $product['price'] ?? null;
                if (!is_string($name) || !is_numeric($price) || $price < 0 || $price > 1e12
                    || !is_numeric($product['id'] ?? null) || preg_match('/\bindustri\b/iu', $name)) {
                    continue;
                }
                // The store searches substrings, so "beras" also returns rice flour.
                if (mb_strtolower(trim($item['name'])) === 'beras' && preg_match('/\btepung\s+beras\b/iu', $name)) {
                    continue;
                }
                $options[] = [
                    'id' => (int) $product['id'], 'name' => $name, 'price' => (int) round($price),
                ];
            }
            usort($options, static fn ($a, $b) => [$a['price'], $a['id']] <=> [$b['price'], $b['id']]);
            $item['products'] = $options;
            $item['subtotal'] = null;
            if ($options === []) {
                $missing++;
                continue;
            }
            $item['subtotal'] = $item['quantity'] * $options[0]['price'];
            $subtotal += $item['subtotal'];
        }
        return [
            'items' => $items, 'missing' => $missing, 'subtotal' => $subtotal,
            'total' => $missing === 0 ? $subtotal : null, 'currency' => 'IDR',
        ];
    }
}
