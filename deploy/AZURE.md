# Rencana hosting di VM Azure yang sama

Konfigurasi ini disiapkan untuk tahap berikutnya. Semua perintah di bawah dijalankan dari folder proyek di VM saat siap melakukan deployment. Periksa kapasitas disk, memori, port 8090, akses ke API toko, dan konfigurasi HTTPS saat itu. Tidak diperlukan akses database toko.

## Siapkan container

1. Salin kode proyek ke direktori tersendiri. Abaikan vendor, .env, cache, SQLite lokal, serta build.
2. Buat .env produksi dari deploy/azure.env.example dan ganti alamat contoh dengan nama host HTTPS yang sudah dipilih. Gunakan JWT khusus dengan izin baca harga, bukan JWT admin. Tentukan hash admin melalui tools/admin-hash.php atau biarkan kosong untuk menonaktifkan login. Simpan berkas agar dapat dibaca oleh www-data container dan pemilik VM saja.
3. Bangun image dan jalankan migrasi dengan pengguna www-data agar SQLite dapat ditulis oleh Apache.

```bash
docker compose config --quiet
docker compose build
docker compose run --rm --user www-data paketku php spark migrate --all
docker compose run --rm --user www-data paketku php spark db:seed CatalogSeeder
docker compose up -d
docker compose ps
curl -fsS http://127.0.0.1:8090/api/kategori
```

Volume paket_data menyimpan seluruh writable. Gunakan cadangan SQLite konsisten sebelum migrasi berikutnya. Hindari menghapus volume. Gunakan satu instance aplikasi untuk konfigurasi SQLite ini. File .env di-mount hanya baca sehingga perubahan pada file perlu diikuti pembuatan ulang container bila file diganti.

## HTTPS

- Gunakan nama host khusus, misalnya paketku.example.org, dengan DNS menuju IP VM dan sertifikat yang mencakup nama itu. Sertifikat IP toko tidak mencakup hostname baru.
- Konfigurasi Compose mengikat port 8090 ke loopback. Tidak perlu membuka port 8090 di Azure. Gunakan reverse proxy HTTPS yang sudah melayani 443 pada VM.
- Jika Apache toko berjalan di container, tambahkan koneksi ke jaringan eksternal `paket-belanja-hemat_default` pada layanan Apache melalui konfigurasi Compose toko yang ada. Pertahankan jaringan default, volume dan aturan TLS lama. Jangan menimpa file override yang sudah ada. Apache harus dapat menjangkau `http://paketku:80/`. Jika proxy berada langsung di host, gunakan `http://127.0.0.1:8090/`.
- Adaptasi deploy/paketku-vhost.conf.example sebagai virtual host tambahan. Pastikan modul yang tercantum aktif, jalur sertifikat benar dan pembaruan sertifikat me-reload Apache. Uji konfigurasi Apache sebelum reload. Pertahankan akses toko dan pengecualian challenge sertifikat yang ada.
- Verifikasi bahwa TOKO_URL dapat dijangkau dari dalam container PaketKu lewat HTTPS. Bila VM tidak bisa menjangkau IP publiknya sendiri, gunakan nama DNS dengan resolusi internal dan sertifikat yang cocok. Pertahankan verifikasi TLS.

## Uji setelah publikasi

Buka beranda toko dan PaketKu. Periksa /api/kategori, /api/paket/1, /api/paket/1/estimasi, login admin, dan validitas HTTPS dari luar VM. Gunakan produk yang dikenali oleh toko untuk membandingkan total. Jika harga gagal, cek token, sertifikat dan log aplikasi. Jika perlu kembali ke versi sebelumnya, nonaktifkan hanya vhost PaketKu dan hentikan container PaketKu dengan docker compose stop dari direktori PaketKu.
