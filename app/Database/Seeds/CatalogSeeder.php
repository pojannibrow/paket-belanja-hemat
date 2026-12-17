<?php

namespace App\Database\Seeds;

use App\Models\Catalog;
use CodeIgniter\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('categories')->countAll() > 0) {
            return;
        }
        $this->db->transStart();
        $ids = [];
        foreach (['mahasiswa' => 'Anak kos', 'keluarga' => 'Keluarga', 'donasi' => 'Donasi', 'umkm' => 'Usaha kecil'] as $slug => $name) {
            $this->db->table('categories')->insert(compact('slug', 'name'));
            $ids[$slug] = (int) $this->db->insertID();
        }
        $catalog = new Catalog();
        $packages = [
            ['mahasiswa', 'Anak Kos Seminggu', 'Bekal masak sederhana untuk sela-sela kuliah.', ['Beras' => 2, 'Minyak Goreng' => 1, 'Telur Ayam' => 1, 'Gula Pasir' => 1, 'Garam Dapur' => 1]],
            ['keluarga', 'Dapur Keluarga', 'Bahan pokok untuk mengisi ulang persediaan dapur.', ['Minyak Goreng' => 2, 'Telur Ayam' => 2, 'Kecap Manis' => 1, 'Beras' => 5, 'Garam Dapur' => 1]],
            ['umkm', 'Kedai Kopi Susu', 'Stok awal untuk meracik kopi susu dan kopi hitam.', ['Susu Kental Manis' => 3, 'Kopi Bubuk' => 4, 'Gula Pasir' => 2]],
            ['donasi', 'Berbagi Sembako', 'Paket bahan pokok tahan simpan untuk dibagikan.', ['Gula Pasir' => 1, 'Beras' => 5, 'Minyak Goreng' => 1, 'Mie Instan' => 5]],
            ['umkm', 'Gerobak Gorengan', 'Persediaan tepung, minyak, dan bumbu dasar.', ['Minyak Goreng' => 3, 'Tepung Terigu' => 4, 'Garam Dapur' => 1]],
            ['mahasiswa', 'Teman Begadang', 'Mi dan minuman hangat untuk malam mengerjakan tugas.', ['Kopi Bubuk' => 1, 'Mie Instan' => 3, 'Telur Ayam' => 1, 'Gula Pasir' => 1]],
            ['keluarga', 'Akhir Pekan Manis', 'Bahan dasar untuk membuat kue bersama keluarga.', ['Tepung Terigu' => 1, 'Susu Kental Manis' => 2, 'Telur Ayam' => 1, 'Gula Pasir' => 1]],
            ['donasi', 'Dapur Umum', 'Persediaan untuk kegiatan masak bersama warga.', ['Telur Ayam' => 5, 'Beras' => 15, 'Kecap Manis' => 2, 'Garam Dapur' => 2, 'Minyak Goreng' => 4]],
            ['mahasiswa', 'Sarapan Praktis', 'Pilihan sederhana untuk pagi sebelum kelas.', ['Telur Ayam' => 1, 'Kopi Bubuk' => 1, 'Susu Kental Manis' => 1]],
            ['umkm', 'Warung Mi', 'Bahan dasar untuk berjualan mi telur.', ['Kecap Manis' => 1, 'Mie Instan' => 20, 'Telur Ayam' => 2, 'Minyak Goreng' => 1]],
            ['donasi', 'Bingkisan Warga', 'Minuman dan bahan dapur untuk bingkisan tetangga.', ['Kopi Bubuk' => 1, 'Gula Pasir' => 1, 'Minyak Goreng' => 1, 'Susu Kental Manis' => 1]],
            ['keluarga', 'Bekal Sekolah', 'Persediaan untuk menyiapkan bekal nasi dan telur.', ['Beras' => 2, 'Telur Ayam' => 1, 'Kecap Manis' => 1, 'Minyak Goreng' => 1]],
        ];
        foreach ($packages as [$slug, $name, $description, $items]) {
            $catalog->save(['category_id' => $ids[$slug], 'name' => $name, 'description' => $description], $items);
        }
        $this->db->transComplete();
    }
}
