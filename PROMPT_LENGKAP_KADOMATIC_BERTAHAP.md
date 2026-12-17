# Prompt Lengkap Pembangunan KadoMatic V2 Secara Bertahap

> Dokumen ini berisi arahan untuk AI coding agent agar melanjutkan KadoMatic secara bertahap. Jalankan **satu tahap per satu permintaan**. Jangan meminta AI membangun seluruh sistem sekaligus.

## 1. Cara Memakai Dokumen Ini

1. Buka repository/proyek KadoMatic yang sedang digunakan.
2. Salin bagian **Prompt Induk** ke AI coding agent.
3. Minta AI mengerjakan hanya **Tahap 0 — Audit dan Rencana**.
4. Setelah hasil tahap itu kamu periksa, kirim prompt tahap berikutnya saja.
5. Setelah setiap tahap, minta ringkasan file yang berubah, cara menjalankan, keputusan yang dibuat, dan pekerjaan yang belum selesai.
6. Jangan lanjut otomatis. Tahap berikutnya dimulai hanya setelah kamu meminta: **“Lanjut Tahap N.”**

### Kondisi proyek yang menjadi acuan

Berdasarkan dokumen progres tertanggal 26 November 2026:

- Nama proyek: **KadoMatic V2**.
- Proyek sudah memiliki MVP lokal berbasis **Laravel 13, Filament 5, dan SQLite**.
- Tahap analisis, fondasi aplikasi, CRUD data/admin, rekomendasi dasar, serta integrasi UMKM/promosi telah dikerjakan.
- Mesin rekomendasi dan desain responsif masih perlu diselaraskan dengan mockup.
- Layanan berbayar, verifikasi pembayaran, dan dashboard bisnis masih menjadi pekerjaan berikutnya.
- Jangan menganggap status tersebut selalu akurat. Audit repository yang benar-benar tersedia sebelum mengubah kode.

## 2. Rekomendasi Stack

Stack pilihanmu bisa digunakan dengan pembagian peran berikut:

| Bagian | Pilihan | Peran |
|---|---|---|
| Backend dan aturan bisnis | Laravel | Route, validasi, autentikasi, otorisasi, ORM, layanan rekomendasi, transaksi, dan API bila diperlukan |
| Frontend publik | React + Inertia | Halaman publik interaktif dalam satu aplikasi Laravel, tanpa membuat backend kedua |
| Admin | Filament | Panel admin yang sudah ada untuk mengelola hadiah, kategori, usia, UMKM, promosi, pesanan, dan laporan |
| CSS | Tailwind CSS | Sistem utility CSS dan komponen responsif |
| Database target | PostgreSQL | Database pengembangan/deployment yang dituju |
| Runtime dan build frontend | Node.js + npm | Menjalankan Vite, memasang paket JavaScript, dan membangun aset React/Tailwind; **bukan** server API terpisah |
| Build asset | Vite | Mengompilasi React, TypeScript bila dipakai, dan Tailwind |

### Keputusan arsitektur yang disarankan

- Gunakan **Laravel sebagai satu-satunya backend utama**. Jangan membuat API server Node.js kedua untuk fitur yang sudah dapat ditangani Laravel. Dua backend akan menambah pekerjaan autentikasi, validasi, deployment, dan sinkronisasi data.
- Gunakan **React melalui Inertia** untuk antarmuka publik. Pertahankan Filament untuk admin agar fitur admin Laravel yang sudah dibuat tidak perlu ditulis ulang dalam React.
- Gunakan PostgreSQL sebagai target utama. Saat migrasi dari SQLite, periksa kompatibilitas migrasi, seed, query, tipe data, pencarian, dan pengujian; jangan sekadar mengganti `.env` lalu menganggap migrasi berhasil.
- Pertahankan SQLite sebagai opsi lokal sementara hanya bila itu membantu demo/offline. Pastikan PostgreSQL tetap diuji sebelum fitur dinyatakan siap.
- Jangan menambahkan microservice, Redis, payment gateway, layanan AI eksternal, atau Node API terpisah sebelum ada kebutuhan yang terbukti.

## 3. Prompt Induk

Salin prompt berikut sebagai instruksi utama untuk coding agent:

```text
Bertindaklah sebagai software architect dan senior full-stack engineer yang kritis. Bangun KadoMatic V2 secara bertahap, dengan menjaga aplikasi yang sudah ada tetap berjalan.

TUJUAN PRODUK
KadoMatic membantu orang menemukan ide hadiah yang cocok berdasarkan momen/acara, penerima atau kelompok usia, dan anggaran. Sistem menampilkan alasan serta skor kecocokan yang dapat dipahami, lalu mengarahkan calon pembeli ke WhatsApp atau marketplace milik UMKM.

BATAS PRODUK
KadoMatic adalah sistem rekomendasi dan penghubung ke UMKM, bukan marketplace/e-commerce penuh. Pada MVP:
- Jangan membuat keranjang, checkout produk, pengiriman, atau pengelolaan stok transaksi.
- Pembelian hadiah berlangsung di luar KadoMatic.
- Harga adalah harga referensi yang dikelola admin dan dapat berubah.
- Jangan menyatakan pesanan ke UMKM berhasil hanya karena tombol WhatsApp diklik.
- Promosi berbayar tidak boleh mengubah skor kecocokan dan harus diberi label yang terlihat.
- Fitur layanan premium adalah pesanan jasa rekomendasi KadoMatic, bukan pembelian hadiah. Verifikasi pembayaran manual harus ditandai manual; jangan mengklaim payment gateway otomatis.

STACK DAN PEMBAGIAN TANGGUNG JAWAB
- Laravel menjadi backend, sumber aturan bisnis, autentikasi, validasi, otorisasi, ORM, dan akses database.
- React + Inertia menjadi frontend publik. Gunakan starter kit resmi/struktur proyek yang sesuai dengan versi Laravel yang benar-benar terpasang.
- Filament yang sudah ada tetap menjadi panel admin, kecuali audit menemukan alasan teknis kuat untuk perubahan.
- Tailwind CSS digunakan untuk styling.
- Node.js/npm digunakan sebagai runtime tool frontend dan Vite, bukan sebagai backend API kedua.
- PostgreSQL adalah database target. Jika repository saat ini menggunakan SQLite, lakukan migrasi dalam tahap terpisah dan tetap jaga cara demo lokal yang dibutuhkan.
- Jangan mengubah versi mayor framework atau mengganti arsitektur tanpa menunjukkan alasan, dampak, dan rencana migrasi terlebih dahulu.

KONDISI AWAL
Repository mungkin sudah berisi MVP Laravel 13 + Filament 5 + SQLite. Fitur yang tercatat sudah ada: halaman beranda, form kriteria, hasil/detail rekomendasi dasar, model acara/usia/UMKM/hadiah/promosi/klik, CRUD admin, redirect ke UMKM, dan pencatatan click event. Dokumen progres menyebut layanan berbayar dan dashboard sebagai pekerjaan berikutnya. Semua ini wajib diverifikasi dari kode; jangan mempercayai dokumentasi saja.

ATURAN KERJA BERTAHAP
1. Kerjakan hanya tahap yang diminta dalam pesan saat ini.
2. Jangan mengerjakan tahap selanjutnya, jangan membuat seluruh backlog sekaligus, dan jangan melakukan refactor besar tanpa kebutuhan tahap ini.
3. Sebelum mengubah kode, periksa repository, README, AGENTS.md, composer.json, package.json, routes, migrations, tests, dan dokumen progres yang tersedia.
4. Bedakan fitur yang sudah ada, yang belum ada, dan yang belum dapat diverifikasi. Jangan mengklaim implementasi atau hasil tes yang tidak kamu lihat sendiri.
5. Jangan menghapus atau mengganti data, database, file upload, route, atau fitur berjalan tanpa migrasi yang aman dan alasan yang jelas.
6. Untuk setiap tahap: nyatakan tujuan, batas perubahan, dependensi, dan kriteria selesai sebelum coding. Setelah coding, tampilkan ringkasan file yang diubah, perintah menjalankan, hasil verifikasi, risiko tersisa, dan tahap berikutnya yang menunggu instruksi.
7. Jika keputusan penting belum tersedia, pilih asumsi yang paling kecil dampaknya, catat sebagai asumsi, lalu lanjutkan pekerjaan yang aman. Ajukan pertanyaan hanya jika keputusan itu benar-benar memblokir tahap saat ini.
8. Gunakan bahasa Indonesia untuk antarmuka, label, validasi, dan dokumentasi pengguna.
9. UI harus mengikuti referensi visual KadoMatic yang diberikan: latar putih/abu muda, navy #0F1B33, biru utama #155EEF, aksen oranye sekitar #F05A13, kartu produk, tampilan bersih, dan responsif. Jangan menyalin teks mockup yang berisi angka/demo sebagai data nyata.
10. Buat kode sederhana dan mudah dijelaskan mahasiswa. Hindari abstraksi berlebihan, ketergantungan baru tanpa alasan, data hard-coded untuk statistik, dan klaim palsu.
11. Tulis/ubah pengujian hanya bila tahap yang sedang dikerjakan meminta implementasi atau verifikasi tersebut; jalankan pemeriksaan yang relevan dan laporkan hasil sebenarnya.
12. Jangan menyimpan rahasia, password, token, nomor pembayaran, atau credential produksi di source control.

AKTOR
- Pengunjung: mencari ide hadiah, melihat detail, dan menuju kanal UMKM; tidak wajib membuat akun untuk fitur gratis MVP.
- Pengguna layanan premium: mengisi kebutuhan, membuat pesanan jasa, mengirim bukti bayar, dan melihat status pesanan.
- Admin: mengelola konten, UMKM, promosi, pembayaran, pesanan, dan laporan.
- UMKM: pada tahap awal datanya dikelola admin; portal mandiri adalah fitur lanjutan, bukan prasyarat MVP.
- Tim KadoMatic: memproses konsultasi/rekomendasi secara manual bila layanan tersebut diaktifkan.

FITUR INTI
A. Publik: beranda, pencarian kado, wizard kriteria tiga langkah (momen, penerima/usia, budget), hasil rekomendasi, filter/urutkan yang relevan, detail produk, simpan favorit bila memang masuk tahap, serta tombol WhatsApp/marketplace.
B. Rekomendasi: hanya produk aktif yang cocok acara dan usia, serta berada di anggaran yang dipilih. Tampilkan hasil kosong dengan saran mengubah kriteria.
C. Skor: gunakan formula transparan target 100 poin: momen 40, kecocokan penerima/usia 30, anggaran 30. Promosi tidak menambah skor. Tampilkan komponen skor dan alasan yang berasal dari data/formula, bukan teks acak.
D. UMKM: profil mitra, produk aktif, harga referensi, tautan pembelian, status tersedia/pre-order bila datanya dikelola, serta click tracking ke kanal eksternal.
E. Promosi: paket Basic Rp25.000/7 hari, Standard Rp50.000/14 hari, Premium Rp100.000/30 hari sesuai dokumen proyek. Promosi hanya aktif jika pembayaran sudah diverifikasi, status aktif, dan masih dalam periode. Produk promosi tetap wajib relevan.
F. Jasa premium yang direncanakan: Rekomendasi Personal Rp5.000 dan Konsultasi Hadiah Rp10.000. Harga ini adalah asumsi dari dokumen progres dan harus mudah dikonfigurasi admin; jangan hard-code di banyak tempat.
G. Admin: CRUD acara, kelompok usia, UMKM, hadiah, promosi; verifikasi pembayaran; kelola pesanan jasa; dashboard yang membaca data aktual; ekspor laporan bila masuk tahap.

ATURAN PRIVASI DAN KEAMANAN
- Validasi input di server. Gunakan validasi file untuk MIME, ukuran, nama penyimpanan, dan lokasi yang tidak mengeksekusi file.
- Gunakan autentikasi dan policy/otorisasi untuk tindakan admin. Jangan mengandalkan menyembunyikan tombol di UI.
- Simpan password dengan mekanisme hashing framework.
- Untuk click tracking, jangan simpan IP mentah. Jika perlu identifikasi kasar, gunakan hash berkunci/berumur pendek sesuai kebijakan privasi dan minimalkan user-agent.
- Jangan menyimpan informasi pembayaran kartu. Untuk MVP manual, simpan status, referensi, bukti bayar dengan akses terbatas, waktu, dan admin pemeriksa.
- Hindari menampilkan data personal pesanan di dashboard publik.
- Berikan status dan pesan error yang jelas; jangan bocorkan stack trace pada pengguna.

DESAIN YANG DILAMPIRKAN
Gunakan file berikut sebagai referensi visual, bukan sebagai spesifikasi backend:
- 01-kadomatic-v2-desktop-beranda.png
- 02-kadomatic-v2-desktop-hasil.png
- 03-kadomatic-v2-mobile-form.png
- 04-kadomatic-v2-mobile-hasil.png
- 05-kadomatic-v2-mobile-premium.png
- 06-kadomatic-v2-desktop-admin.png
- 07-kadomatic-v2-tablet-responsive.png
Periksa aset yang tersedia di repository/workspace. Jangan mengarang bila suatu file tidak tersedia.

HASIL WAJIB TIAP TAHAP
- Tujuan dan cakupan tahap.
- Ringkasan keadaan sebelum perubahan.
- File yang dibuat/diubah.
- Langkah menjalankan atau migrasi yang diperlukan.
- Verifikasi yang benar-benar dilakukan beserta hasilnya.
- Risiko/keterbatasan dan keputusan/asumsi.
- Daftar hal yang belum dikerjakan.
- Berhenti setelah tahap selesai dan tunggu instruksi eksplisit untuk lanjut.
```

## 4. Urutan Tahap Pembangunan

Tahapan ini sengaja kecil. Mulai dari **Tahap 0**, lalu berhenti setelah selesai. Jika repository berbeda dari dokumen progres, sesuaikan rencana sebelum coding.

### Tahap 0 — Audit Repository dan Rencana Konkret

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 0: audit repository KadoMatic dan buat rencana berdasarkan kode yang benar-benar tersedia. Jangan mengubah kode atau database.

Periksa struktur proyek, AGENTS.md, README, composer.json, package.json, versi PHP/Laravel/Filament/React/Inertia/Tailwind/Node, konfigurasi database, migrations, models, controllers, routes, views/components, Filament resources, seeders, tests, dan dokumen progres.

Buat tabel: fitur yang sudah ada, bukti file/route, status (terverifikasi/belum), gap terhadap mockup, risiko, dan rekomendasi urutan kerja. Perhatikan bahwa target stack adalah Laravel + React/Inertia + Tailwind + PostgreSQL, Node hanya tooling frontend, serta Filament mungkin sudah digunakan.

Akhiri dengan daftar tahap paling kecil berikutnya dan pertanyaan yang benar-benar memblokir saja. Jangan mulai tahap berikutnya.
```

**Selesai jika:** audit berbasis bukti kode, status MVP jelas, target arsitektur diputuskan, dan tidak ada file berubah.

### Tahap 1 — Fondasi Frontend dan PostgreSQL Tanpa Merusak MVP

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 1 berdasarkan hasil audit. Siapkan fondasi stack target Laravel + React/Inertia + Tailwind + Vite/Node dan koneksi PostgreSQL, tanpa mengimplementasikan ulang fitur bisnis.

Pertahankan Filament jika memang sudah terpasang. Tentukan apakah frontend React/Inertia dipasang di aplikasi yang sama atau sudah tersedia. Jangan membuat backend Node.js kedua. Jika menambahkan PostgreSQL, dokumentasikan variabel .env.example, extensions/driver yang dibutuhkan, dan langkah migrasi lokal. Jangan menulis credential nyata.

Pastikan halaman/route lama dan demo lokal tetap berjalan jika itu bagian dari kebutuhan proyek. Bila perpindahan database terlalu berisiko untuk satu tahap, siapkan konfigurasi/connection dan lakukan migrasi skema hanya setelah kompatibilitas dibuktikan. Jangan menghapus SQLite sampai PostgreSQL berhasil diverifikasi.

Batasi perubahan pada fondasi. Laporkan keputusan versi berdasarkan file yang terpasang, file yang berubah, cara menjalankan Vite/Laravel, dan hasil verifikasi. Berhenti setelah Tahap 1.
```

**Selesai jika:** frontend React bisa dirender melalui jalur yang dipilih, Tailwind terkompilasi, admin lama tidak rusak, dan koneksi PostgreSQL dapat dikonfigurasi serta diverifikasi tanpa credential di repo.

### Tahap 2 — Kerangka UI dan Design System Responsif

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 2. Buat kerangka UI publik KadoMatic sesuai mockup: header/navigasi, warna, tipografi, tombol, kartu, container, footer, dan layout responsif dasar. Gunakan React/Inertia sesuai fondasi proyek dan Tailwind.

Jangan mengubah algoritma rekomendasi atau database. Reuse route dan data yang sudah ada. Implementasikan shell beranda agar konten lama tetap bisa dipakai; jangan membuat seluruh halaman detail sekaligus. Pastikan mobile, tablet, dan desktop tertata, navigasi bisa diakses keyboard, fokus terlihat, dan komponen punya state loading/error bila relevan.

Berhenti setelah kerangka UI dan laporkan perbedaan dari mockup yang belum dikerjakan.
```

**Selesai jika:** komponen dasar dan beranda responsive tersedia, tidak ada konten penting yang overflow, dan tidak ada angka/statistik palsu.

### Tahap 3 — Alur Cari Kado Gratis (Wizard dan Hasil)

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 3. Implementasikan alur gratis dari beranda ke form wizard tiga langkah: (1) momen/acara, (2) penerima/kelompok usia, (3) rentang budget. Gunakan data kategori dan usia dari database, validasi server-side Laravel, simpan state saat berpindah langkah, dan tampilkan ringkasan kriteria pada halaman hasil.

Hubungkan ke mesin pencarian yang sudah ada; jangan menduplikasi aturan rekomendasi di React. Pertahankan route yang dipakai bila memungkinkan. Buat empty state yang mengarahkan pengguna untuk mengubah budget/kriteria. Detail produk dan redirect mengikuti cakupan yang sudah ada.

Jangan menambahkan login wajib, favorit, payment, atau filter lanjutan pada tahap ini. Berhenti setelah alur utama selesai.
```

**Selesai jika:** pengguna bisa memilih kriteria, melanjutkan/kembali tanpa kehilangan input, mengirim form valid, melihat produk yang sesuai, dan menerima hasil kosong yang jelas.

### Tahap 4 — Mesin Skor Transparan dan Filter Hasil

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 4. Audit formula skor yang sekarang ada, lalu ganti/sempurnakan menjadi formula yang eksplisit dan dapat dijelaskan: momen maksimal 40 poin, usia/penerima maksimal 30 poin, anggaran maksimal 30 poin, total maksimal 100.

Tetapkan aturan nilai parsial secara konsisten dan dokumentasikan. Cocokkan dulu produk melalui syarat keras: status aktif, momen sesuai, usia sesuai, dan harga di dalam rentang budget. Produk yang gagal syarat keras tidak boleh muncul hanya karena skornya tinggi. Promosi tidak menambah skor kecocokan. Jika produk promosi diprioritaskan dalam urutan, label promosi harus jelas dan urutannya tidak boleh menyesatkan.

Tampilkan rincian skor serta alasan yang dibentuk dari komponen skor pada kartu rekomendasi utama dan/atau detail. Jangan membuat alasan AI bebas atau klaim popularitas tanpa data. Tambahkan filter/sort sederhana hanya bila data dan UX mendukung. Jangan menyentuh premium atau dashboard.
```

**Selesai jika:** formula terdokumentasi, skor tidak melebihi 100, kriteria wajib benar-benar menjadi filter, alasan konsisten dengan skor, dan promosi tidak memengaruhi skor.

### Tahap 5 — Detail Produk, UMKM, dan Click Tracking

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 5. Sempurnakan detail produk dan jalur menuju UMKM. Pastikan produk menampilkan harga referensi, deskripsi, identitas mitra, status ketersediaan bila datanya ada, kanal pembelian, serta tanggal pembaruan harga bila tersedia.

Pastikan redirect hanya berlaku untuk produk aktif dengan URL yang valid. Catat click event di backend sebelum redirect, simpan kanal dan timestamp, dan jangan simpan IP mentah. Cegah redirect terbuka ke domain arbitrary yang diberikan melalui input request. Tautan WhatsApp harus dibentuk/validasi dengan nomor mitra yang telah disimpan. Jangan menyatakan bahwa klik adalah pembelian.

Promosi hanya aktif bila status pembayaran paid, status promosi active, dan tanggal saat ini berada di dalam periode. Promosi tetap harus lolos kriteria relevansi dan ditandai pada UI. Jangan membuat portal UMKM dalam tahap ini.
```

**Selesai jika:** detail jelas, outbound link aman, pencatatan klik berjalan, privasi diperhatikan, dan logika promosi sesuai aturan.

### Tahap 6 — Pesanan Jasa Premium (Tanpa Payment Gateway Otomatis)

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 6. Implementasikan alur jasa berbayar yang tercatat di dokumen proyek: Rekomendasi Personal (harga konfigurasi awal Rp5.000) dan Konsultasi Hadiah (harga konfigurasi awal Rp10.000).

Buat pesanan jasa dengan nomor unik, form kebutuhan penerima yang relevan, ringkasan pesanan, status terkontrol, unggah bukti pembayaran yang aman, dan halaman status untuk pemesan sesuai pendekatan autentikasi/tautan aman yang tersedia. Admin dapat menyetujui atau menolak pembayaran dan memasukkan alasan. Jangan membuat payment gateway otomatis, jangan menyimpan data kartu, dan jangan menganggap bukti upload sebagai pembayaran valid sebelum admin menyetujui.

Batasi akses: pengguna hanya dapat membaca pesanannya sendiri; admin dapat memproses semua pesanan sesuai role. Harga harus terkonfigurasi, bukan ditulis berulang di kode. Jelaskan bagaimana tim KadoMatic mengirimkan hasil rekomendasi secara manual. Jangan membuat notifikasi email/WhatsApp eksternal bila belum ada layanan dan konfigurasi.
```

**Selesai jika:** order dapat dibuat, status/pembayaran berubah hanya melalui aturan yang sah, bukti bayar tidak publik, akses terotorisasi, dan harga/janji layanan jelas.

### Tahap 7 — Dashboard Admin dan Laporan Aktual

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 7. Buat ringkasan dashboard admin dengan angka yang dihitung dari database aktual: pendapatan jasa yang telah diverifikasi, pendapatan promosi yang telah dibayar, pembayaran terverifikasi, klik WhatsApp/marketplace, produk aktif, produk yang paling sering dihubungi, dan aktivitas terbaru yang benar-benar dicatat.

Definisikan tiap metrik, filter periode, zona waktu, dan cara menangani refund/pembatalan bila belum didukung. Jangan menampilkan angka statis atau menganggap click sebagai transaksi. Jika grafik dibuat, sumber datanya harus jelas dan konsisten dengan total. Jangan mengekspos rincian personal kepada publik. Ekspor laporan hanya jika data dan formatnya selesai.
```

**Selesai jika:** semua angka berasal dari query nyata, label tidak mengklaim pendapatan yang belum dibayar, periode konsisten, dan admin memiliki akses yang tepat.

### Tahap 8 — Favorit, Akun, dan Portal UMKM (Opsional, setelah MVP tervalidasi)

**Prompt untuk AI:**

```text
Kerjakan hanya satu fitur yang saya pilih dari Tahap 8. Jangan membuat semua fitur opsional sekaligus.

Pilihan yang dapat direncanakan: favorit pengguna, akun pengguna, portal UMKM untuk mengelola profil/produk, pengajuan promosi mandiri, atau statistik promosi untuk mitra. Sebelum coding, jelaskan manfaat, risiko privasi/keamanan, perubahan skema, dampak operasional, dan cara menghindari UMKM mengubah data tanpa moderasi. Pertahankan admin sebagai pihak yang menyetujui produk dan promosi.
```

**Catatan:** Jangan bangun tahap opsional sebelum proses rekomendasi gratis, data mitra, dan layanan inti sudah stabil.

### Tahap 9 — QA, Deployment, Backup, dan Dokumentasi

**Prompt untuk AI:**

```text
Kerjakan hanya Tahap 9. Audit aplikasi secara menyeluruh terhadap acceptance criteria yang sudah ditetapkan tanpa menambah fitur baru.

Verifikasi alur publik, validasi, autentikasi/otorisasi admin, pengelolaan file, PostgreSQL, empty/loading/error states, responsivitas 375 px / 768 px / desktop, aksesibilitas keyboard dasar, tautan UMKM, click tracking, pembayaran manual, dan konsistensi laporan. Jalankan hanya tes/perintah pemeriksaan yang sesuai konfigurasi repository dan laporkan hasil nyata.

Siapkan dokumentasi instalasi lokal, contoh konfigurasi tanpa secret, setup PostgreSQL, migrasi/seed, build produksi, deployment, backup database/file, dan pemulihan. Jangan deploy atau mengirim pesan kepada pihak luar tanpa instruksi eksplisit. Jangan menandai proyek selesai jika ada acceptance criteria wajib yang gagal.
```

**Selesai jika:** alur MVP dapat dijalankan ulang dengan dokumentasi, tes/pemeriksaan yang disepakati lolos, backup dapat dipulihkan, dan gap tersisa tertulis.

## 5. Aturan Bisnis yang Harus Konsisten

### Rekomendasi gratis

1. Produk nonaktif selalu dikecualikan.
2. Produk harus cocok dengan momen dan kelompok usia yang dipilih.
3. Harga harus berada dalam batas budget pengguna.
4. Jika tidak ada produk yang cocok, tampilkan empty state; jangan melonggarkan filter diam-diam.
5. Skor target: momen 40, penerima/usia 30, budget 30. Skor adalah kecocokan terhadap kriteria, bukan probabilitas pembelian.
6. Penjelasan skor harus berasal dari faktor yang benar-benar dihitung.

### Promosi mitra

Promosi dianggap aktif hanya jika ketiga syarat terpenuhi: status promosi `active`, status pembayaran `paid`, dan waktu saat ini di antara tanggal mulai serta tanggal selesai. Produk promosi tidak boleh mengalahkan relevansi dan wajib diberi label `Promosi`.

Paket referensi awal:

| Paket | Harga referensi | Durasi |
|---|---:|---:|
| Basic | Rp25.000 | 7 hari |
| Standard | Rp50.000 | 14 hari |
| Premium | Rp100.000 | 30 hari |

### Jasa rekomendasi

| Layanan | Harga referensi | Pemenuhan |
|---|---:|---|
| Rekomendasi Personal | Rp5.000 | Tim memberi daftar/ide rekomendasi sesuai kebutuhan |
| Konsultasi Hadiah | Rp10.000 | Tim membantu kebutuhan hadiah yang lebih khusus |

Harga dan isi layanan di tabel adalah rancangan yang tercantum di dokumen progres, bukan harga pasar atau integrasi pembayaran yang sudah aktif. Konfirmasi/ubah lewat konfigurasi admin sebelum publikasi.

## 6. Saran Kritis Sebelum Menambah Fitur

1. **Prioritaskan bukti bahwa rekomendasi berguna.** Risiko terbesarnya bukan kekurangan fitur, tetapi produk sedikit/tidak relevan, harga tidak diperbarui, dan alasan skor tidak dapat dipercaya.
2. **Jangan gunakan Node.js sebagai backend kedua dulu.** Laravel sudah memegang data, admin, dan alur utama. Node sebagai tooling React/Vite sudah memenuhi kebutuhan stack Node tanpa menggandakan sistem.
3. **Migrasi SQLite ke PostgreSQL perlu tahap khusus.** Beberapa query, tipe data, constraint, dan pencarian bisa berbeda; migrasi yang gagal dapat merusak demo lokal.
4. **Pembayaran manual tidak sama dengan payment gateway.** Untuk MVP, labeli alur sebagai upload bukti dan verifikasi admin; integrasi payment gateway adalah proyek tambahan dengan biaya, webhook, dan rekonsiliasi.
5. **Favorit dan akun pengguna tidak wajib untuk validasi awal.** Akun berarti tambahan pengelolaan data pribadi dan reset password. Mulai tanpa akun bila tidak ada manfaat yang cukup.
6. **Dashboard pendapatan harus membedakan pendapatan dibayar dan pending.** Klik ke WhatsApp adalah minat, bukan penjualan.
7. **Stok dan harga UMKM cepat berubah.** Tampilkan “harga referensi” dan tanggal terakhir diperbarui bila informasi tersebut tersedia.
8. **Konten katalog adalah bagian dari produk.** Buat proses moderasi untuk foto, kategori, link, harga, dan status produk agar rekomendasi punya pilihan yang cukup.

## 7. Definisi Selesai untuk MVP

MVP dinyatakan siap dipresentasikan bila:

- Pengguna dapat menyelesaikan pencarian gratis di desktop dan ponsel.
- Hasil memenuhi syarat relevansi dan anggaran, dengan skor yang dapat dijelaskan.
- Pengguna dapat memahami bahwa pembelian dilakukan langsung kepada UMKM.
- Redirect UMKM dan click tracking berfungsi tanpa menyimpan IP mentah.
- Admin dapat mengelola data katalog dan promosi.
- Promosi tidak menyesatkan dan tidak mengubah skor kecocokan.
- PostgreSQL sudah diuji sebagai database target, atau keterbatasan SQLite lokal ditulis eksplisit.
- Layanan berbayar hanya dipresentasikan sebagai aktif jika alur order, bukti, verifikasi, dan status benar-benar selesai.
- Tidak ada angka dashboard statis yang ditampilkan sebagai data aktual.
- Panduan setup, demo, dan backup tersedia.

## 8. Referensi Teknis Resmi

- [Laravel 13 React Starter Kit](https://laravel.com/docs/13.x/starter-kits) — referensi integrasi Laravel dengan React/Inertia.
- [Laravel Frontend](https://laravel.com/docs/13.x/frontend) — pilihan pendekatan frontend pada Laravel.
- [Laravel Database](https://laravel.com/docs/13.x/database) — konfigurasi database, termasuk PostgreSQL.
- [Tailwind CSS dengan Laravel dan Vite](https://tailwindcss.com/docs/installation/framework-guides/laravel/vite) — integrasi Tailwind.
- [Node.js: About](https://nodejs.org/en/about) — Node.js sebagai JavaScript runtime.

## 9. Prompt Singkat untuk Memulai Sekarang

```text
Baca PROMPT_LENGKAP_KADOMATIC_BERTAHAP.md sampai selesai dan patuhi Prompt Induk. Mulai hanya dari Tahap 0 — Audit Repository dan Rencana Konkret. Periksa kode yang benar-benar ada, jangan ubah file atau database, jangan mengerjakan tahap berikutnya, dan berhenti setelah memberi audit serta rencana.
```
