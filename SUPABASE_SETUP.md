# Menyambungkan KadoMatic ke Supabase Cloud

Supabase menjadi PostgreSQL terkelola untuk KadoMatic. Laravel tetap menangani situs, login admin, dan query database. Supabase Auth dan Data API tidak diperlukan oleh alur ini.

## 1. Project Supabase sudah dibuat

Project **KadoMatic** sudah dibuat di region **Southeast Asia (Singapore)** pada organisasi Supabase yang kamu pilih. [Buka project](https://supabase.com/dashboard/project/iismnlevpltzixvdfxqa).

Schema privat `kadomatic` juga sudah dibuat lewat SQL Editor. Data API dinonaktifkan karena aplikasi Laravel mengakses PostgreSQL langsung. Jangan kirim kata sandi database ke chat atau masukkan ke Git.

Di dashboard project, tekan **Connect** → pilih **Session pooler** → salin URI port `5432` untuk dipakai pada langkah berikutnya. Jika membuat project pengganti, jalankan [setup.sql](app/database/supabase/setup.sql) sekali lebih dulu.

Session pooler mendukung koneksi IPv4-only. URI direct biasanya memerlukan IPv6 atau IPv4 add-on. Untuk Laravel, gunakan URI session pooler dari dashboard dan jangan menyusun host/username sendiri. [Panduan koneksi](https://supabase.com/docs/guides/database/connecting-to-postgres)

## 2. Simpan koneksi dengan PowerShell

Dari folder proyek jalankan:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\CONFIGURE-SUPABASE.ps1
```

Tempel URI Session Pooler dari dashboard dengan placeholder `[YOUR-PASSWORD]` tetap ada. Setelah itu, ketik password database saat diminta; input password disembunyikan dan script meng-encode karakter khusus secara otomatis. Script menyimpan `DB_CONNECTION`, `DB_URL`, `DB_SCHEMA`, dan `DB_SSLMODE` ke `app/.env` tanpa mencetak URI.

## 3. Status koneksi database

Koneksi cloud sudah berhasil. Migrasi Laravel dan seeder sudah selesai dijalankan; tabel serta katalog demo tersedia pada schema privat `kadomatic`. Launcher Windows proyek memilih PHP yang memiliki driver PostgreSQL dan mengaktifkannya saat diperlukan.

Yang masih perlu dilakukan adalah membuat akun admin dan memverifikasi alur CRUD dari panel ke halaman publik. Dari folder `app`, jalankan perintah berikut pada PHP yang sudah memiliki ekstensi `pdo_pgsql` aktif:

```powershell
php artisan app:make-admin
```

Perintah tersebut meminta nama, email, dan kata sandi admin. Akun dibuat pada database yang sedang aktif. Data SQLite lokal tidak disalin otomatis; jika katalog lokal sudah diedit, ekspor/impornya perlu dilakukan sebelum mengganti koneksi.

Supabase menyarankan koneksi terenkripsi `sslmode=require`; project ini menyimpannya sebagai `DB_SSLMODE`. [Panduan Laravel Supabase](https://supabase.com/docs/guides/getting-started/quickstarts/laravel)

## 4. Aktifkan unggah foto produk

Form produk sudah menerima gambar dari HP atau komputer dan menyimpannya ke Supabase Storage. Sekali saja, siapkan:

1. Di Supabase, buka **Storage → New bucket**, beri nama `kadomatic-products`, lalu aktifkan **Public bucket** agar foto produk bisa dilihat pengunjung.
2. Di Supabase **Project Settings → API Keys → Secret keys**, salin key `sb_secret_...` (jangan gunakan Publishable key).
3. Dari folder `app`, tambahkan key itu ke environment Production Vercel tanpa menaruhnya di Git:

   ```powershell
   vercel env add SUPABASE_SERVICE_ROLE_KEY production
   ```

   Tempel key saat CLI meminta nilainya. Setelah selesai, deploy ulang dengan `vercel --prod --archive=tgz --yes`.

Key tersebut hanya dipakai server Laravel untuk upload; jangan memasukkannya ke kode frontend atau mengirimkannya ke chat. Secret key melewati kebijakan RLS, jadi simpan di environment server saja. [Panduan API keys Supabase](https://supabase.com/docs/guides/getting-started/api-keys)

## Kembali ke SQLite lokal

Jalankan `CONFIGURE-SUPABASE.ps1` tidak diperlukan untuk kembali ke lokal. Ubah di `app/.env`:

```env
DB_CONNECTION=sqlite
DB_URL=
DB_SCHEMA=public
DB_SSLMODE=prefer
```

Koneksi aplikasi dan isi tiap database terpisah. Jangan jalankan `migrate:fresh` pada database Supabase yang sudah berisi data.
