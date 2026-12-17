# KadoMatic

**Persembahan KadoMatic untuk setiap momen.**

KadoMatic adalah platform rekomendasi hadiah berdasarkan momen, kelompok usia penerima, dan anggaran. Pengguna dapat menjelajahi produk UMKM, melihat detail hadiah, lalu menghubungi toko melalui WhatsApp.

[Buka website KadoMatic](https://kadomatic.vercel.app) · [Baca panduan proyek](app/README.md)

## Fitur utama

- Rekomendasi dasar gratis berdasarkan momen, penerima, dan anggaran.
- Jelajah produk dari UMKM mitra.
- Konsultasi hadiah Rp10.000 melalui WhatsApp admin dengan konfirmasi pembayaran manual.
- Profil dan panduan penggunaan.
- Dashboard admin untuk mengelola produk, foto, mitra, dan kategori.

## Struktur proyek

- [`app/`](app/) — aplikasi Laravel, React, dan Inertia.
- [`app/README.md`](app/README.md) — penjelasan fitur, konfigurasi, dan cara menjalankan aplikasi.
- [`app/database/`](app/database/) — migrasi, seeder, dan konfigurasi awal Supabase.

## Teknologi

Laravel, React, Inertia, Vite, Filament, Supabase PostgreSQL dan Storage, serta Vercel.

## Mulai mengembangkan

Masuk ke folder aplikasi, pasang dependensi, dan ikuti [panduan konfigurasi](app/README.md#menjalankan-secara-lokal).

```powershell
Set-Location app
composer install
npm.cmd ci
npm.cmd run build
```

Konfigurasikan `.env` secara lokal. Kredensial database dan kunci rahasia disimpan di environment, di luar GitHub.
