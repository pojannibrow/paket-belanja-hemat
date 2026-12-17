<?php

namespace App\Controllers;

use App\Models\Catalog;
use CodeIgniter\Exceptions\PageNotFoundException;
use InvalidArgumentException;

class Admin extends BaseController
{
    private function authorized(): bool
    {
        $hash = (string) getenv('ADMIN_PASSWORD_HASH');
        return $hash !== '' && hash_equals(hash('sha256', $hash), (string) session('admin'));
    }

    public function index($id = null)
    {
        $data = ['title' => 'Kelola paket', 'active' => $this->authorized()];
        if ($data['active']) {
            $catalog = new Catalog();
            $data['categories'] = $catalog->categories();
            $data['packages'] = $catalog->packages();
            $data['edit'] = $id === null ? null : $catalog->find((int) $id);
            if ($id !== null && !$data['edit']) {
                throw PageNotFoundException::forPageNotFound();
            }
        }
        return view('admin', $data);
    }

    public function login()
    {
        $password = $this->request->getPost('password');
        $hash = (string) getenv('ADMIN_PASSWORD_HASH');
        if (!service('throttler')->check('paket-login-' . $this->request->getIPAddress(), 6, 60)
            || !is_string($password) || $hash === '' || !password_verify($password, $hash)) {
            return redirect()->to('admin')->with('error', 'Gagal masuk. Periksa sandi atau coba lagi nanti.');
        }
        session()->regenerate(true);
        session()->set('admin', hash('sha256', $hash));
        return redirect()->to('admin');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('admin');
    }

    public function save()
    {
        if (!$this->authorized()) {
            return redirect()->to('admin');
        }
        $catalog = new Catalog();
        $rawId = $this->request->getPost('id');
        $id = $rawId === '' ? null : filter_var($rawId, FILTER_VALIDATE_INT);
        if ($id !== null && (!$id || !$catalog->find($id))) {
            throw PageNotFoundException::forPageNotFound();
        }
        $target = $id ? 'admin/edit/' . $id : 'admin';
        $values = $this->request->getPost(['name', 'description', 'category_id', 'items']);
        if (!$this->validateData($values, [
            'name' => 'required|string|max_length[100]',
            'description' => 'required|string|max_length[500]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'items' => 'required|string|max_length[9000]',
        ])) {
            return redirect()->to($target)->withInput()->with('error', 'Lengkapi nama, kategori, keterangan, dan isi paket.');
        }
        try {
            $items = $this->parseItems($values['items']);
        } catch (InvalidArgumentException $e) {
            return redirect()->to($target)->withInput()->with('error', $e->getMessage());
        }
        $catalog->save([
            'name' => trim($values['name']), 'description' => trim($values['description']),
            'category_id' => (int) $values['category_id'],
        ], $items, $id);
        return redirect()->to('admin')->with('notice', 'Paket tersimpan.');
    }

    private function parseItems(string $lines): array
    {
        $items = $seen = [];
        foreach (preg_split('/\R/u', trim($lines)) as $line) {
            if (trim($line) === '') {
                continue;
            }
            [$name, $quantity] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
            $key = mb_strtolower($name);
            if (mb_strlen($name) > 150 || !preg_match('/\p{L}/u', $name) || isset($seen[$key])
                || !preg_match('/^[1-9]\d{0,2}$/D', $quantity)) {
                throw new InvalidArgumentException('Gunakan nama unik dan jumlah 1–999, misalnya Beras | 2.');
            }
            $seen[$key] = true;
            $items[$name] = (int) $quantity;
        }
        if (!$items || count($items) > 50) {
            throw new InvalidArgumentException('Satu paket harus berisi 1–50 jenis barang.');
        }
        return $items;
    }

    public function delete($id)
    {
        if (!$this->authorized()) {
            return redirect()->to('admin');
        }
        (new Catalog())->delete((int) $id);
        return redirect()->to('admin')->with('notice', 'Paket dihapus.');
    }
}
