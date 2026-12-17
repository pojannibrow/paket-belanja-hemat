<?php

namespace App\Controllers;

use App\Libraries\Estimator;
use App\Libraries\Store;
use App\Models\Catalog;
use CodeIgniter\Exceptions\PageNotFoundException;

class Katalog extends BaseController
{
    private function filters(): array
    {
        $values = [];
        foreach (['kategori', 'q'] as $key) {
            $value = $this->request->getGet($key);
            $values[] = is_string($value) ? mb_substr(trim($value), 0, 100) : '';
        }
        return $values;
    }

    public function index()
    {
        $catalog = new Catalog();
        [$slug, $query] = $this->filters();
        return view('catalog', [
            'title' => 'Katalog paket', 'categories' => $catalog->categories(),
            'packages' => $catalog->packages($slug, $query), 'slug' => $slug, 'query' => $query,
        ]);
    }

    public function detail($id)
    {
        $package = (new Catalog())->find((int) $id);
        if (!$package) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('detail', ['title' => $package['name'], 'package' => $package]);
    }

    public function docs()
    {
        return view('docs', ['title' => 'Panduan API']);
    }

    public function categories()
    {
        return $this->response->setJSON(['data' => (new Catalog())->categories()]);
    }

    public function packages()
    {
        return $this->response->setJSON(['data' => (new Catalog())->packages(...$this->filters())]);
    }

    public function package($id)
    {
        $package = (new Catalog())->find((int) $id);
        return $package ? $this->response->setJSON(['data' => $package]) : $this->missing();
    }

    public function estimate($id)
    {
        $package = (new Catalog())->find((int) $id);
        if (!$package) {
            return $this->missing();
        }
        try {
            $groups = (new Store())->prices(array_column($package['items'], 'name'));
        } catch (\Exception $e) {
            log_message('error', 'Koneksi toko gagal ({type}, {code}).', [
                'type' => get_class($e), 'code' => $e->getCode(),
            ]);
            return $this->response->setStatusCode(503)->setJSON([
                'message' => 'Harga toko belum tersedia. Komposisi paket tetap bisa dilihat.',
                'data' => $package,
            ]);
        }
        $estimate = (new Estimator())->calculate($package['items'], $groups);
        return $this->response->setJSON(['data' => $estimate + $package]);
    }

    private function missing()
    {
        return $this->response->setStatusCode(404)->setJSON(['message' => 'Paket tidak ditemukan.']);
    }
}
