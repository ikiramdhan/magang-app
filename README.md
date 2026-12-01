# Magang DIKP

PWA untuk memantau tugas dan absensi anak magang tim DIKP. Laravel 12 + MySQL. Domain: `magang.kobennews.id`.

## Peran
- **admin**: semua anak magang, Pengaturan (koordinat, radius, jam kerja), kelola akun dan pembagian mentor.
- **mentor**: hanya anak magang miliknya (relasi `mentor_intern`, maks. 2 mentor per anak magang): tugas, absensi, review, logbook.
- **magang**: absen (GPS + swafoto), tugas, profil dan foto.

## Pasang di lokal
```
composer install
cp .env.example .env      # isi DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Akun awal (seeder): `admin@example.com`, `mentor@example.com`, `sari@example.com`, password `ganti-password`. **Ganti sebelum produksi.**

GPS dan kamera hanya jalan di HTTPS (atau localhost).

## Deploy Hostinger
1. Arahkan subdomain `magang.kobennews.id` ke folder `public/` (document root).
2. `git pull`, `composer install --no-dev -o`, `php artisan migrate --force`, `php artisan storage:link`, `php artisan config:cache`.
3. Cron (tiap menit) agar alpa otomatis jalan:
   `* * * * * cd /path/ke/magang-app && php artisan schedule:run >> /dev/null 2>&1`

## Catatan
- Setelah admin mengisi koordinat di Pengaturan, absen baru bisa dipakai.
- Jarak dihitung di server (haversine). PWA tidak bisa mendeteksi lokasi palsu.
- Logbook: Excel = CSV, PDF = halaman cetak (Cetak / Simpan PDF dari browser).
- Selfie disimpan privat (`storage/app/private`), hanya bisa dibuka pemilik dan mentornya.
