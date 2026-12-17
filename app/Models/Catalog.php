<?php

namespace App\Models;

use CodeIgniter\Database\BaseConnection;
use RuntimeException;

class Catalog
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function categories(): array
    {
        return $this->db->table('categories')->orderBy('id')->get()->getResultArray();
    }

    public function packages(string $category = '', string $query = '', ?int $id = null): array
    {
        $builder = $this->db->table('packages p')
            ->select('p.*, c.slug AS category_slug, c.name AS category')
            ->join('categories c', 'c.id = p.category_id');
        if ($category !== '') {
            $builder->where('c.slug', $category);
        }
        if ($id !== null) {
            $builder->where('p.id', $id);
        }
        if ($query !== '') {
            $builder->groupStart()->like('p.name', $query)->orLike('p.description', $query)->groupEnd();
        }
        $rows = $builder->orderBy('p.id')->get()->getResultArray();
        if (!$rows) {
            return [];
        }
        $items = $this->db->table('package_items')->whereIn('package_id', array_column($rows, 'id'))
            ->orderBy('id')->get()->getResultArray();
        $groups = [];
        foreach ($items as $item) {
            $groups[$item['package_id']][] = ['name' => $item['name'], 'quantity' => (int) $item['quantity']];
        }
        foreach ($rows as &$row) {
            $row['items'] = $groups[$row['id']] ?? [];
        }
        return $rows;
    }

    public function find(int $id): ?array
    {
        return $this->packages(id: $id)[0] ?? null;
    }

    public function save(array $package, array $items, ?int $id = null): int
    {
        $this->db->transStart();
        if ($id === null) {
            $this->db->table('packages')->insert($package);
            $id = (int) $this->db->insertID();
        } else {
            $this->db->table('packages')->where('id', $id)->update($package);
            $this->db->table('package_items')->where('package_id', $id)->delete();
        }
        foreach ($items as $name => $quantity) {
            $this->db->table('package_items')->insert([
                'package_id' => $id, 'name' => $name, 'quantity' => $quantity,
            ]);
        }
        if (!$this->db->transComplete()) {
            throw new RuntimeException('Paket tidak tersimpan.');
        }
        return $id;
    }

    public function delete(int $id): void
    {
        $this->db->table('packages')->where('id', $id)->delete();
    }
}
