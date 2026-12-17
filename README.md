# KadoMatic

KadoMatic membantu pengunjung menemukan ide hadiah berdasarkan momen, kelompok usia, dan anggaran. Aplikasi dibangun ulang di folder ini memakai Laravel 13, React/Inertia, Tailwind, Vite, PostgreSQL Supabase Cloud, SQLite untuk lokal, dan Filament 5.

## Status fitur

- Pengunjung dapat mencari hadiah dan melihat alasan kecocokannya.
- Katalog hadiah, kategori momen, kelompok usia, dan mitra sekarang tersimpan di database.
- Admin dapat mengelola produk dan referensi lewat Filament di `/admin`.
- Detail produk menyediakan tombol WhatsApp Business setelah nomor mitra diisi dari panel.
- Project Supabase **KadoMatic** di region Singapore sudah dikonfigurasi. Migrasi Laravel dan seeder sudah berhasil dijalankan; lima produk demo beserta data referensi awal tersedia di schema privat `kadomatic`.
- Catatan klik mitra, promosi, layanan premium, dan deployment Cloudflare masih tahap berikutnya.

Detail alur kerja dosen ada di [ALUR_PENGEMBANGAN.md](ALUR_PENGEMBANGAN.md), sedangkan pekerjaan tersisa tercatat di [CHECKLIST_PENGEMBANGAN.md](CHECKLIST_PENGEMBANGAN.md).

Untuk memakai database Supabase, ikuti [panduan konfigurasi Supabase](SUPABASE_SETUP.md) dan jalankan [script PowerShell](CONFIGURE-SUPABASE.ps1). Jangan bagikan URI database atau kata sandinya.

## Menjalankan di Windows

Perlu PHP 8.3+, Composer 2, dan Node.js 24+ dengan npm. Dari PowerShell di folder proyek, perintah migrasi berikut berlaku untuk database yang dikonfigurasi di `app/.env`:

```powershell
Set-Location app
composer install
Copy-Item .env.example .env
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan app:make-admin
php artisan serve --host=127.0.0.1 --port=8765
```

Perintah admin akan meminta nama, email, dan kata sandi (minimal 12 karakter dengan huruf besar, huruf kecil, dan angka). Masuk ke [panel admin lokal](http://127.0.0.1:8765/admin). Jangan menaruh kata sandi admin dalam file atau perintah terminal.

Di komputer pengembangan, dependensi sudah tersedia. Klik dua kali [START-KADOMATIC.bat](START-KADOMATIC.bat) untuk membuka situs lokal. Sebelum masuk `/admin`, buat akun admin dengan `php artisan app:make-admin` dari folder `app`; perintah akan meminta nama, email, dan kata sandi. Launcher memilih PHP proyek dan mengaktifkan ekstensi PostgreSQL jika koneksi Supabase sedang dipakai.

## Alur demo

1. Buka situs dan pilih **Temukan kado**.
2. Pilih **Wisuda**, **Dewasa**, dan anggaran **Rp75–150 ribu**. Katalog demo memberi skor Buket Bunga Kering **98/100** dan Cangkir Keramik **91/100**.
3. Buka detail Buket Bunga Kering. Tombol WhatsApp baru muncul setelah nomor mitra diisi melalui **Mitra toko** di panel admin.
4. Masuk ke `/admin`, ubah produk atau referensi, lalu buka situs publik untuk melihat perubahan dari database.

## Database

SQLite dapat digunakan untuk pengembangan lokal. Seeder mengisi lima produk dan referensi awal, aman dijalankan berulang dengan `php artisan db:seed`. Migrasi dan seeder juga sudah berhasil dijalankan pada PostgreSQL Supabase. Verifikasi CRUD melalui panel admin dan perubahan data dari panel ke halaman publik masih menjadi pekerjaan berikutnya.
