# KadoMatic

Persembahan KadoMatic untuk kamu yang ingin menemukan hadiah yang tepat di setiap momen.

[Buka website KadoMatic](https://kadomatic.vercel.app)

## Tentang KadoMatic

KadoMatic membantu pengguna menemukan ide hadiah berdasarkan momen, kelompok usia penerima, dan anggaran. Katalog menampilkan produk dari UMKM mitra. Pembeli dapat menghubungi toko mitra melalui WhatsApp untuk memesan.

KadoMatic adalah platform rekomendasi. Pembelian produk dan pembayaran produk ditangani langsung oleh toko mitra.

## Fitur

- **Cari kado** — rekomendasi gratis berdasarkan momen, usia, dan anggaran.
- **Jelajah ide** — katalog produk dari UMKM aktif beserta halaman detail dan kontak toko.
- **Konsultasi hadiah** — bantuan memilih hadiah bersama tim KadoMatic seharga Rp10.000 per konsultasi. Pembayaran dikonfirmasi manual oleh admin.
- **Profil dan panduan** — informasi platform serta petunjuk untuk pengguna, UMKM, dan admin.
- **Dashboard admin** — kelola produk, foto, mitra, kategori momen, dan kelompok usia.

## Teknologi

Laravel, Inertia, React, Vite, Filament, Supabase PostgreSQL dan Storage, serta Vercel.

## Menjalankan secara lokal

Siapkan PHP 8.3 atau lebih baru, Composer, Node.js, dan ekstensi PHP PostgreSQL. Dari folder `app` jalankan

```powershell
composer install
npm.cmd ci
npm.cmd run build
```

Buat file `.env` lokal dengan konfigurasi Laravel dan koneksi Supabase milikmu. Isi `APP_KEY`, `APP_URL`, `DB_CONNECTION=pgsql`, `DB_URL`, `DB_SCHEMA=kadomatic`, `DB_SSLMODE=require`, `SUPABASE_URL`, dan `SUPABASE_STORAGE_BUCKET`. Untuk unggah gambar, isi `SUPABASE_SERVICE_ROLE_KEY` di server. Nomor konsultasi dapat diatur melalui `KADOMATIC_WHATSAPP_NUMBER` dalam format internasional.

Jika `APP_KEY` belum dibuat, jalankan

```powershell
php artisan key:generate
```

Untuk database baru, jalankan `database/supabase/setup.sql` melalui SQL Editor Supabase, lalu jalankan migrasi pada database yang sudah dikonfigurasi

```powershell
php artisan migrate
php artisan serve
```

Buat akun admin melalui `php artisan app:make-admin`. Halaman login admin tersedia di `/admin`.

## Deployment

Konfigurasi Vercel tersedia di `vercel.json` dan `Dockerfile`. Atur variabel lingkungan dan kredensial melalui pengaturan project Vercel. File `.env` dan kunci rahasia tidak disimpan di GitHub.
