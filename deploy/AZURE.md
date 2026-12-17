# PaketKu di Azure

Produksi berjalan pada VM khusus Ubuntu 24.04 dengan Nginx, PHP 8.3 FPM dan PostgreSQL 16. Proyek berada di `/var/www/paket-belanja-hemat`. Document root Nginx hanya menunjuk ke `public/`. Konfigurasi Docker di root proyek merupakan alternatif untuk demo SQLite lokal dan tidak dipakai oleh VM ini.

- [Website](https://172.197.176.47/) dan [panduan API](https://172.197.176.47/panduan) dilayani melalui HTTPS. HTTP dialihkan ke HTTPS kecuali untuk validasi sertifikat.
- Database `paketku` dan role aplikasi berada di PostgreSQL lokal. Port 5432 hanya mendengarkan localhost. Batasi SSH ke IP pengelola dan izinkan TCP 80 serta 443 untuk publik.
- Untuk daftar paket, kategori dan isi, CI4 membaca database sendiri. Estimasi membuat satu permintaan per paket ke API toko di VM lain. JWT terbatas untuk pembacaan produk dan pencarian harga batch disimpan hanya di server.
- `deploy/nginx.conf.example` sesuai dengan konfigurasi host saat dipasang. Sebelum mengaktifkan HTTPS pada host baru, arahkan port 80 ke webroot /var/www/html untuk ACME dan terbitkan sertifikat untuk IP yang benar.
- File `.env` produksi mengikuti `deploy/azure.env.example`. Isi sandi database acak, token baca toko dan hash sandi admin di VM. File ini harus terbaca oleh pemilik deployment dan grup www-data saja (0640). Izinkan PHP menulis ke `writable/`. Jangan menyimpan salinan rahasia di bawah public atau Git.
- Gunakan `php tools/admin-hash.php` untuk membuat hash baru saat mengganti sandi admin. Simpan hash dalam petik tunggal dan perbarui catatan sandi pengelola secara aman.

## Memperbarui aplikasi

Buat cadangan sebelum migrasi. Periksa perubahan terbaru dan jalankan perintah dari akun pengelola VM. Jangan mengganti .env dengan contoh dari Git.

```bash
cd /var/www/paket-belanja-hemat
sudo -u postgres pg_dump -Fc -d paketku -f "/var/backups/paketku/paketku-$(date +%Y%m%d-%H%M%S).dump"
git pull --ff-only origin main
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
sudo -u www-data php spark migrate --all
sudo systemctl reload php8.3-fpm
```

Hanya saat menyiapkan database kosong, jalankan `sudo -u www-data php spark db:seed CatalogSeeder` sesudah migrasi. Data awal memuat empat kategori, dua belas paket dan 48 baris komposisi. Perubahan admin tersimpan di database. Jangan mereset database untuk memperbarui kode.

## Pemeriksaan layanan

```bash
sudo systemctl is-active nginx php8.3-fpm postgresql snap.certbot.renew.timer
sudo nginx -t
sudo -u postgres psql -d paketku -c 'select count(*) from packages'
curl -fsS https://172.197.176.47/api/kategori
curl -fsS https://172.197.176.47/api/paket/1/estimasi
sudo /snap/bin/certbot certificates
```

Certbot menggunakan webroot /var/www/html dan timer pembaruan. Deploy hook menguji konfigurasi lalu memuat ulang Nginx. Pertahankan akses publik untuk validasi HTTP di port 80. Pantau kedaluwarsa token toko secara terpisah dari sertifikat. Untuk HTTP 503 pada estimasi, periksa token, konektivitas dan validitas TLS toko. Untuk masalah lain periksa log di writable/logs serta log Nginx.
