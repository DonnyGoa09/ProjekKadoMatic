# Alur Pengembangan KadoMatic

KadoMatic dibangun dari awal di folder `ProjekKadoMatic`. Tujuan versi awalnya adalah membantu pengunjung menemukan hadiah yang sesuai dengan momen, kelompok usia penerima, dan anggaran.

## Proses pengerjaan

| Tahap | Pekerjaan | Bukti yang dapat diperiksa | Status |
|---|---|---|---|
| 1. Analisis kebutuhan | Menentukan tiga kriteria pencarian dan alur dari beranda hingga detail hadiah. | [Dokumen alur](alur%20kadomatic%20%282%29.docx) dan [rencana pengembangan](PROMPT_LENGKAP_KADOMATIC_BERTAHAP.md). | Selesai untuk alur publik awal |
| 2. Fondasi aplikasi | Membuat proyek Laravel baru, menghubungkan React melalui Inertia, menyiapkan Vite/Tailwind, SQLite lokal, panel Filament, login admin, dan penyimpanan foto. | [Dependensi Laravel](app/composer.json), [migrasi](app/database/migrations), [panduan menjalankan](README.md). | Lokal berjalan; akun admin dibuat melalui CLI |
| 3. Implementasi alur publik | Membuat pencarian tiga langkah, validasi Laravel, filter katalog database, skor, hasil kosong, dan detail hadiah. | [Route dan aturan rekomendasi](app/routes/web.php), [seeder](app/database/seeders/DatabaseSeeder.php), [antarmuka React](app/resources/js/app.jsx). | Katalog SQLite berjalan; HTTP demo diperiksa |
| 4. Evaluasi dan desain ulang | Memperbaiki navigasi keyboard dan pesan validasi, lalu mengganti desain halaman berdasarkan referensi panduan hadiah Pinterest. Menambahkan foto produk, pilihan anggaran cepat, dan tautan kembali dari detail ke hasil. | [Gaya halaman publik](app/resources/css/app.css), [foto](app/public/images), [gaya panel admin](app/public/css/kadomatic-admin.css), [referensi Pinterest](https://create.pinterest.com/blog/boards-gift-guides-curated-inspiration/). | Desain baru diterapkan |
| 5. Verifikasi versi awal | Memeriksa migrasi dan seeder SQLite, rute admin, build Vite, halaman utama, rekomendasi, detail, serta pengalihan halaman katalog admin ke login. | Skenario demo dan perintah pemeriksaan di bawah. | Build, lint PHP, dan smoke HTTP lulus; migrasi PostgreSQL dan seeder cloud juga berhasil |
| 6. Database katalog dan admin | Mengelola produk, mitra, momen, kelompok usia, unggahan gambar, dan hak akses melalui Filament. Menghubungkan PostgreSQL Supabase. | [Resource Filament](app/app/Filament/Resources), [model](app/app/Models), [panduan Supabase](SUPABASE_SETUP.md), [script setup](CONFIGURE-SUPABASE.ps1). | Koneksi, migrasi, dan seeder cloud siap; akun admin serta verifikasi CRUD langsung masih menunggu |
| 7. WhatsApp Business | Menampilkan toko terkait dan menyediakan tautan WhatsApp dari nomor mitra yang valid. | [Detail dan tautan mitra](app/routes/web.php), [form mitra](app/app/Filament/Resources/Partners/PartnerResource.php). | Siap setelah nomor mitra diatur admin |

## Alur sistem yang berjalan

```mermaid
flowchart TD
    subgraph Admin["Alur admin"]
        P["Buat akun admin lewat CLI"] --> Q["Masuk ke /admin"]
        Q --> R{"Akun memiliki hak admin?"}
        R -->|"Tidak"| S["Akses panel ditolak"]
        R -->|"Ya"| T["Kelola produk, mitra, momen, dan kelompok usia"]
        T --> U[("Database aktif: SQLite lokal atau PostgreSQL Supabase")]
    end
    A["Buka beranda"] --> B["Pilih momen"]
    B --> C["Pilih kelompok usia"]
    C --> D["Isi batas anggaran"]
    D --> E["Laravel memvalidasi kriteria"]
    E -->|"Input perlu diperbaiki"| L["Kembali ke langkah yang perlu diperbaiki"]
    U --> F["Saring database berdasarkan momen, usia, stok, dan harga"]
    E -->|"Input valid"| F
    F --> G{"Ada hadiah yang sesuai?"}
    G -->|"Tidak"| H["Tampilkan hasil kosong dan tautan ubah kriteria"]
    H --> B
    G -->|"Ya"| I["Hitung dan urutkan skor kecocokan"]
    I --> J["Tampilkan hasil beserta rincian skor"]
    J --> K["Buka detail hadiah"]
    K --> M{"Nomor mitra diatur?"}
    M -->|"Ya"| N["Buka percakapan WhatsApp Business"]
    M -->|"Belum"| O["Tampilkan info bahwa nomor belum diatur"]
    K -->|"Kembali dengan kriteria yang sama"| J
```

Aturan skor memberi 40 poin untuk momen dan 30 poin untuk usia setelah hadiah lolos filter. Anggaran memberi hingga 30 poin. Harga yang lebih dekat ke titik tengah rentang mendapat skor anggaran lebih tinggi.

## Demo untuk dosen

1. Buka [KadoMatic lokal](http://127.0.0.1:8765/) dan pilih **Temukan kado**.
2. Pilih **Wisuda**, **Dewasa**, lalu **Rp75–150 ribu**. Hasil demo menampilkan Buket Bunga Kering dengan skor **98/100** dan Cangkir Keramik dengan skor **91/100**.
3. Buka rincian skor **98/100** untuk melihat pembagian **40/40**, **30/30**, dan **28/30**.
4. Buka detail Buket Bunga Kering, lalu tekan **Kembali ke rekomendasi** untuk melihat lagi hasil dengan kriteria yang sama.
5. Pilih **Ubah kriteria** dan coba **Wisuda**, **Anak-anak**, dengan anggaran **Rp0–Rp1.000**. Halaman menampilkan pesan bahwa belum ada hadiah yang cocok.

## Tahap berikutnya

| Tahap | Pekerjaan | Bukti penyelesaian |
|---|---|---|
| 6. Verifikasi admin dan database | Periksa CRUD panel, perubahan katalog publik, keamanan akun, dan jalankan migrasi pada PostgreSQL jika dipakai. | Bukti perubahan produk dari panel dan catatan kompatibilitas database. |
| 7. Analitik dan promosi | Tambahkan catatan klik mitra, paket, periode tayang, dan verifikasi pembayaran promosi. | Klik dan promosi dapat dilacak ke data sumber. |
| 8. Premium dan laporan | Siapkan pemesanan jasa, bukti bayar privat, verifikasi manual, serta ringkasan dari data aktual. | Status pesanan berubah sesuai hasil verifikasi dan angka laporan dapat ditelusuri ke data sumber. |
| 9. Pengujian akhir | Uji alur publik dan admin, kompatibilitas PostgreSQL, responsivitas, serta prosedur instalasi dan pemulihan. | Catatan pengujian dan panduan instalasi tersedia untuk pemeriksaan. |

Dokumen ini merangkum urutan kerja berdasarkan hasil dan bukti yang tersedia saat ini. Nomor WhatsApp pada mitra demo sengaja dikosongkan; admin perlu memasukkan nomor toko yang sudah dikonfirmasi sebelum tautan dibuka pengunjung.

