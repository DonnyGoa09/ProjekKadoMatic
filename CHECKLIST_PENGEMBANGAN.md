# Checklist Pengembangan KadoMatic

**Pembaruan 2 Desember 2026**

KadoMatic membantu pengguna menemukan ide hadiah berdasarkan momen, kelompok usia penerima, dan anggaran. Checklist ini mencatat hasil yang tersedia di proyek baru `ProjekKadoMatic` dan pekerjaan yang diperlukan hingga siap rilis.

**Posisi saat ini.** Project Supabase KadoMatic di region Singapore sudah dikonfigurasi dengan schema privat `kadomatic`. Migrasi Laravel dan seeder sudah berhasil dijalankan pada PostgreSQL; lima hadiah demo dan data referensi awal sudah tersedia. Akun admin belum dibuat. CRUD lewat panel admin, perubahan produk yang langsung terlihat di publik, serta filter produk nonaktif masih menunggu verifikasi. Tombol WhatsApp aktif setelah admin memasukkan nomor mitra yang benar.

Kotak tercentang menunjukkan pekerjaan yang sudah tersedia dalam lingkup yang tertulis. Centang kotak lainnya setelah hasilnya bisa ditunjukkan atau diverifikasi.

## 1. Analisis kebutuhan — selesai untuk versi awal

- [x] Tentukan tujuan produk, tiga kriteria pencarian, dan alur pengunjung dari beranda hingga detail hadiah.
- [x] Dokumentasikan proses pengembangan, diagram sistem, serta skenario demo. [Alur Pengembangan KadoMatic](ALUR_PENGEMBANGAN.md)

## 2. Fondasi aplikasi — tersedia untuk demo lokal

- [x] Hubungkan Laravel dengan React/Inertia dan siapkan build menggunakan Vite serta Tailwind.
- [x] Siapkan SQLite untuk pengembangan lokal dan tampilan dasar panel Filament.
- [x] Sediakan panduan setup dan launcher Windows. [README](README.md) · [START-KADOMATIC.bat](START-KADOMATIC.bat)

## 3. Pencarian gratis dan detail hadiah — selesai untuk katalog demo

- [x] Buat beranda dan form tiga langkah untuk momen, usia, serta rentang anggaran.
- [x] Validasi kriteria di Laravel dan saring hadiah berdasarkan ketiga kriteria.
- [x] Tampilkan hasil kosong dengan tautan untuk mengubah kriteria.
- [x] Hitung skor kecocokan 40/30/30 dan tampilkan rinciannya pada hasil.
- [x] Buat halaman detail dengan harga referensi dan tautan kembali ke hasil dengan kriteria yang sama. [Route publik](app/routes/web.php) · [Seeder katalog](app/database/seeders/DatabaseSeeder.php)

## 4. Desain antarmuka — versi awal sudah diperbarui

- [x] Terapkan desain baru pada beranda, pencarian, hasil, detail, dan tampilan dasar Filament.
- [x] Tambahkan foto, pilihan anggaran cepat, fokus keyboard antarlangkah, dan pesan saat input perlu diperbaiki. [Antarmuka publik](app/resources/js/app.jsx) · [Aset foto](app/public/images)

## 5. Verifikasi versi awal — selesai dalam lingkup demo

- [x] Jalankan build frontend dan dua tes bawaan Laravel.
- [x] Periksa di browser alur pencarian, anggaran tidak valid, hasil kosong, rincian skor, halaman detail, dan tampilan login admin.
- [x] Periksa lebar beranda pada 375, 768, 812, 1024, dan 1440 px. [Skenario demo](ALUR_PENGEMBANGAN.md#demo-untuk-dosen)

## 6. Database katalog dan fitur admin — migrasi cloud selesai, verifikasi CRUD menunggu

- [x] Buat migrasi dan relasi untuk hadiah, momen, kelompok usia, dan mitra.
- [x] Buat seeder katalog demo dan jalankan migrasi serta seeder pada SQLite.
- [x] Buat halaman Filament untuk mengelola produk, mitra, momen, dan kelompok usia.
- [x] Batasi panel untuk akun admin, gunakan pembatasan percobaan login Filament, dan validasi unggahan gambar.
- [x] Hubungkan pencarian dan halaman publik ke database; contoh pencarian Wisuda/Dewasa/Rp75–150 ribu menampilkan Buket Bunga Kering 98/100 dan Cangkir Keramik 91/100.
- [x] Buat project Supabase di Singapore dan siapkan schema privat `kadomatic`.
- [x] Siapkan konfigurasi Laravel dan script PowerShell yang memasukkan URI tanpa mencetaknya. [Panduan Supabase](SUPABASE_SETUP.md) · [Script konfigurasi](CONFIGURE-SUPABASE.ps1)
- [x] Simpan URI Session Pooler ke `.env` dan aktifkan driver `pdo_pgsql`.
- [x] Hubungkan ke PostgreSQL Supabase, jalankan seluruh migrasi dan seeder, lalu pastikan data katalog demo tersedia.
- [ ] Verifikasi perubahan produk langsung dari panel ke publik dan penyaringan produk nonaktif lewat browser.

## 7. UMKM, tautan pembelian, dan promosi — integrasi mitra dan WhatsApp tersedia sebagian

- [x] Buat data mitra dan hubungkan dengan hadiah. Detail hadiah menampilkan toko dan status produk.
- [x] Sediakan tombol WhatsApp Business dari nomor mitra tervalidasi. Admin perlu memasukkan nomor bisnis aktif pada halaman **Mitra toko**.
- [ ] Catat kanal dan waktu klik di server tanpa menyimpan IP mentah. Laporkan klik sebagai kunjungan ke mitra.
- [ ] Buat pengelolaan paket, periode tayang, dan verifikasi pembayaran promosi oleh admin.
- [ ] Tampilkan label **Promosi** hanya untuk promosi yang aktif, lunas, dan dalam periode. Uji bahwa produk promosi tetap lolos filter dan skor kecocokannya tetap sama.

## 8. Layanan premium dan laporan — belum dibuat

- [ ] Sediakan paket Rekomendasi Personal dan Konsultasi Hadiah dengan harga yang dapat dikonfigurasi.
- [ ] Buat form pesanan jasa, nomor pesanan, serta halaman status dengan akses terbatas.
- [ ] Simpan bukti bayar secara privat. Buat alur admin untuk menyetujui atau menolak pembayaran secara manual dengan catatan.
- [ ] Tetapkan alur pemenuhan layanan dan cara pemesan menerima hasilnya.
- [ ] Buat dashboard yang menghitung pembayaran terverifikasi, pendapatan jasa dan promosi, klik mitra, serta produk aktif dari database. Uji konsistensi laporan untuk setiap periode.

## 9. Pengujian akhir dan rilis — belum dikerjakan

- [ ] Tambahkan tes untuk batas harga, hasil kosong, akses admin, unggahan, promosi, pesanan premium, dan laporan.
- [ ] Lakukan uji menyeluruh di ponsel, tablet, dan desktop, termasuk navigasi keyboard dan pesan saat terjadi kesalahan.
- [ ] Uji migrasi serta fitur di PostgreSQL dan periksa konfigurasi produksi.
- [ ] Siapkan backup database serta file unggahan, lalu uji pemulihannya.
- [ ] Lengkapi petunjuk instalasi, deployment, dan demo. Catat hasil uji serta kendala sebelum menyatakan versi siap rilis.

## Fitur opsional setelah alur inti stabil

- [ ] Favorit atau akun pengguna untuk menyimpan pilihan.
- [ ] Portal mandiri UMKM dengan moderasi admin.

