# PaketKu · Paket Belanja Hemat

Aplikasi CodeIgniter 4 untuk menyusun daftar belanja dan memperkirakan harga per kemasan. PaketKu memakai PostgreSQL di VM Azure dan SQLite untuk demo lokal. [Katalog publik](https://172.197.176.47/) dan [panduan API](https://172.197.176.47/panduan) tersedia melalui HTTPS. Aplikasi lain dapat mengambil kategori dan komposisi paket meskipun toko tidak tersedia.

## Demo lokal bersama API toko

Gunakan PHP 8.2+ dengan ekstensi intl, mbstring, curl dan sqlite3 serta Composer. Letakkan folder `api-toko-sembako` dan `paket-belanja-hemat` sejajar di `mcsd`. Pastikan kedua proyek sudah menjalankan `composer install`. Di PowerShell, jalankan dari folder PaketKu.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item env .env }
php spark migrate
php spark db:seed CatalogSeeder
php tools/demo.php
```

Di komputer pengembangan yang sudah diinisialisasi cukup jalankan **php tools/demo.php**. Buka [katalog](http://127.0.0.1:8090/), [panduan API](http://127.0.0.1:8090/panduan) atau [admin](http://127.0.0.1:8090/admin). Terminal menampilkan sandi sementara. Tekan Enter untuk menghentikan kedua server. Jalankan ulang setelah 24 jam untuk memperbarui token demo.

- PaketKu berjalan di 127.0.0.1 port 8090. Kategori, paket dan isi paket tersimpan di `writable/paket.sqlite`. Perubahan admin tetap tersimpan setelah demo berhenti.
- Port 8091 menjalankan endpoint CI4 asli dari proyek toko lokal dengan database harga contoh di `writable/cache/demo.sqlite` dan kunci JWT acak. Data contoh harga dibuat ulang setiap kali demo dimulai. Server demo hanya menerima POST batch dari komputer sendiri.
- Contoh paket pertama memakai dua kemasan beras, satu minyak, satu telur, satu gula, dan satu garam. Harga contoh menghasilkan Rp95.500. Ganti minyak 1 L menjadi 2 L untuk mendapatkan Rp112.500.
- PaketKu memakai [foto stok Unsplash](PHOTOS.md) serta font Anton dan Manrope yang dilayani dari server sendiri. Nama paket, komposisi, jumlah, dan kategori dimiliki oleh PaketKu. Tombol simpan memakai penyimpanan lokal browser.

## Menjalankan PaketKu secara mandiri

Tanpa folder toko, lakukan instalasi, migrasi dan seeding seperti di atas lalu jalankan perintah berikut sebagai pengganti demo.

```powershell
php spark serve --host 127.0.0.1 --port 8090
```

Katalog dan API paket langsung berjalan. Untuk estimasi, atur `TOKO_URL` dan `TOKO_TOKEN` di `.env`. Masukkan JWT baca produk tanpa awalan Bearer. Mintalah token tersendiri dengan izin baca produk dan batch harga. Pada toko saat ini, profil terbatas itu bernama `resep`. Jangan memakai token admin atau menambahkan nama peran baru tanpa memperbarui filter izin toko.

Aktifkan admin mandiri dengan menjalankan `php tools/admin-hash.php`, mengetik sandi panjang di terminal pribadi, lalu menekan Enter. Input terminal terlihat saat diketik. Salin hash yang tercetak ke `ADMIN_PASSWORD_HASH` dalam petik tunggal. Kosong berarti login dinonaktifkan. Jangan bagikan `.env`.

Admin dapat menambah, mengubah dan menghapus paket dengan memilih salah satu dari empat kategori awal. Isi 1–50 baris unik dengan format `nama barang | jumlah kemasan`, misalnya `Garam Dapur | 1`. Jumlah harus 1–999. Untuk membatasi ukuran, masukkan nama lebih spesifik seperti `Minyak Goreng 1L`. Data awal terdiri atas 12 paket. Seeder tidak mengisi ulang bila kategori sudah ada.

## API untuk aplikasi lain

Semua endpoint GET berikut dapat dipanggil dari backend teman tanpa token toko. Respons berformat JSON dengan properti utama `data`.

| Endpoint | Kegunaan |
|---|---|
| `/api/kategori` | Daftar kategori dan slug |
| `/api/paket` | Daftar beserta isi paket |
| `/api/paket?kategori=mahasiswa&q=kos` | Pencarian nama atau deskripsi dan filter kategori |
| `/api/paket/1` | Satu paket, tanpa ketergantungan pada toko |
| `/api/paket/1/estimasi` | Varian produk, subtotal per baris dan estimasi dalam IDR |

```powershell
Invoke-RestMethod http://127.0.0.1:8090/api/paket/1/estimasi | ConvertTo-Json -Depth 8
```

PaketKu mengirim satu POST ke `/api/products/batch-prices` dengan header Authorization Bearer. Contoh body untuk tiga barang berikut.

```json
{"names":["Beras","Minyak Goreng","Garam Dapur"]}
```

Setiap `data.items[]` berisi nama, `quantity`, pilihan `products` dan `subtotal`. Pilihan awal adalah harga kemasan terendah, tanpa menyamakan berat atau volume. Harga dibulatkan ke rupiah. Produk bertanda industri disaring. Pencarian beras mengecualikan tepung beras. Pencocokan mengikuti pencarian teks toko, jadi periksa nama dan ukuran. Perubahan varian dan kuantitas di halaman hanya memengaruhi simulasi browser.

- HTTP 200 dengan `missing > 0` berarti harga sebagian barang tidak tersedia. `subtotal` hanya menjumlahkan barang yang ditemukan dan `total` bernilai null.
- HTTP 404 berarti ID paket tidak ada.
- HTTP 503 berarti koneksi, token, atau respons toko bermasalah. `data` masih berisi komposisi paket.

## Pengujian dan hosting

Jalankan `vendor/bin/phpunit.bat --no-coverage` di Windows atau `vendor/bin/phpunit --no-coverage` di Linux. Tes otomatis memakai SQLite dalam memori. Panduan deployment PostgreSQL tersedia di [deploy/AZURE.md](deploy/AZURE.md).
