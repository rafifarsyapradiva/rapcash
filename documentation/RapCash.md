# Product Requirements Document (PRD) — RapCash (MVP)

**Nama Produk:** RapCash  
**Versi Dokumen:** 1.0 (Minimum Viable Product)  
**Target Pengguna:** Semua kalangan umum (Pelajar/Mahasiswa, Pekerja/Karyawan, Freelancer, Ibu Rumah Tangga, hingga Pelaku Usaha Mikro)  
**Platform:** Web Application (Responsive Mobile-First)

---

## 1. Ringkasan Produk (Product Overview)

RapCash adalah aplikasi web pencatat keuangan harian (pemasukan dan pengeluaran) yang dirancang agar mudah digunakan oleh siapa saja tanpa perlu paham istilah akuntansi yang rumit. Dengan tampilan visual modern yang menggabungkan kehangatan **Material You**, estetika **Liquid Glass (iOS 26/27)** pada kontrol melayang ber-blur natural, dan kejelasan gaya **Minimalis**, RapCash bertujuan membuat aktivitas mencatat uang terasa ringan, rapi, dan menyenangkan.

### Tujuan MVP
- Memungkinkan pengguna mencatat pemasukan dan pengeluaran dalam hitungan detik (< 10 detik per transaksi).
- Memberikan visibilitas instan terhadap sisa saldo, total pemasukan, dan total pengeluaran bulanan.
- Menyediakan fondasi aplikasi yang stabil, aman, dan siap dikembangkan ke fitur lanjutan.

---

## 2. Tech Stack & Arsitektur

| Komponen | Teknologi | Peran & Implementasi |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel 12 (PHP) | Routing, Autentikasi (Breeze/Fortify), Eloquent ORM, Validasi, Policy keamanan data, dan Blade Templating. |
| **Frontend Styling** | Tailwind CSS | Utility-first styling untuk membangun komponen Liquid Glass (`backdrop-blur`, border translusen) dan responsivitas mobile-first. |
| **Database** | MySQL (via phpMyAdmin) | Penyimpanan data relasional (User, Dompet, Kategori, Transaksi, Anggaran). |
| **Interaktivitas & Animasi UI** | Alpine.js | Modal input transaksi cepat, transisi tab, dropdown filter, toast notification, dan micro-interactions tanpa reload halaman penuh. |
| **Elemen 3D** | Three.js | Visualisasi 3D interaktif ringan (misal: kartu saldo/koin 3D di Landing Page dan elemen visual hero pada Dashboard). |

> **Catatan Performa Three.js:** Gunakan lazy-loading dan batasi poligon/shader agar tetap ringan di HP kelas menengah. Sediakan fallback gambar/CSS statis jika perangkat pengguna mengaktifkan mode hemat daya atau tidak mendukung WebGL.

---

## 3. Sistem Desain (Design System)

### 3.1. Konsep Visual: Material You × Liquid Glass (iOS 26/27) × Minimalis
- **Minimalis (Clean Canvas & Hierarki Tenang):** Latar belakang kanvas solid yang bersih tanpa *mesh gradient* atau *blob* dekoratif, *whitespace* yang lega, pemisah tipis `1px`, dan fokus penuh pada keterbacaan angka serta aksi inti.
- **Material You (Ekspresif & Ramah):** Sudut membulat besar (`rounded-2xl` hingga `rounded-3xl`, serta tombol kapsul `rounded-full`), *tonal surface* yang lembut, tombol Floating Action Button (FAB) yang jelas untuk tambah transaksi, dan hierarki informasi yang nyaman dipindai.
- **Liquid Glass (Referensi iOS 26/27 — Tombol Melayang & Blur Natural):** Kontrol melayang (*floating navbar*, tombol CTA kapsul, *pill switcher*, FAB, modal, dan kartu fokus) memakai efek buram optik natural (`backdrop-filter: blur(20px) saturate(165%)`), pantulan tepi tipis (*specular highlight* `1px solid rgba(255,255,255,0.6)`), dan elevasi lembut saat konten bergulir di baliknya.

### 3.2. Rekomendasi Palet Warna (Tema Hijau Modern)
Tema hijau dipilih karena melambangkan pertumbuhan finansial, ketenangan, dan kepercayaan. Kombinasi Emerald Green (segar & modern) dengan Mint/Sage Tonal (lembut ala Material You) di atas kanvas minimalis:

- **Primary (Aksi Utama & Brand):** `#10B981` (Emerald 500) — Tombol utama melayang, aksen aktif, ikon pemasukan.
- **Primary Hover / Deep:** `#059669` (Emerald 600) — State hover dan penekanan teks.
- **Primary Container (Material You Tonal):** `#D1FAE5` (Emerald 100) — Latar belakang badge, pill kategori aktif.
- **Background Canvas (Light Mode):** `#F6FAF7` (Clean Soft Mint-White solid tanpa gradien/blob dekoratif).
- **Liquid Glass Floating Surface (Light):** `rgba(255, 255, 255, 0.72)` dengan `backdrop-filter: blur(20px) saturate(165%)`, border `rgba(255, 255, 255, 0.65)`, dan ring tipis `rgba(6, 78, 59, 0.08)`.
- **Background Canvas (Dark Mode):** `#091410` (Deep Forest Charcoal solid bersih).
- **Liquid Glass Floating Surface (Dark):** `rgba(16, 36, 28, 0.68)` dengan `backdrop-filter: blur(20px) saturate(165%)` dan border `rgba(255, 255, 255, 0.12)`.

**Semantic Colors:**
- **Pemasukan (Income):** `#10B981` (Hijau Emerald)
- **Pengeluaran (Expense):** `#F43F5E` (Rose 500 — lebih lembut daripada merah murni)
- **Peringatan/Limit Budget:** `#F59E0B` (Amber 500)
- **Transfer Antar Dompet:** `#0EA5E9` (Sky 500)

### 3.3. Rekomendasi Tipografi (Font Pairing)
Kombinasi tipografi (dari Google Fonts) untuk menjaga karakter modern sekaligus keterbacaan angka keuangan:

- **Heading, Display, Body & UI Controls:** **Plus Jakarta Sans** (Weight: 400, 500, 600, 700, 800)  
  *Alasan:* Modern, geometris tapi tetap ramah, sangat bersih di layar kecil (HP), populer di produk fintech/startup Indonesia, dan cocok dengan estetika Liquid Glass.
- **Angka & Nominal Uang:** **JetBrains Mono** atau kelas Tailwind `tabular-nums` pada Plus Jakarta Sans  
  *Alasan:* Memastikan lebar setiap digit angka sama sehingga daftar nominal (`Rp 50.000`, `Rp 1.250.000`) sejajar rapi secara vertikal.

---

## 4. Fitur Utama MVP (Untuk Semua Kalangan Umum)

### 4.1. Landing Page & Autentikasi
- **Landing Page Interaktif:** Menampilkan hero section dengan objek 3D ringan (Three.js — misal kartu/dompet kaca 3D yang mengikuti gerak kursor), penjelasan singkat manfaat RapCash, dan tombol CTA *Mulai Gratis*.
- **Autentikasi:** Daftar (Register), Masuk (Login), Lupa Password, dan Edit Profil (Nama, Email, Foto Profil, Pilihan Mata Uang default IDR).

### 4.2. Dashboard Ringkasan (Beranda)
- **Kartu Saldo Utama (Liquid Glass Card):** Menampilkan Total Saldo Gabungan dari semua dompet, dilengkapi tombol Hide/Show Saldo (ikon mata) untuk privasi di tempat umum.
- **Ringkasan Bulan Ini:** 2 kartu mini untuk Total Pemasukan dan Total Pengeluaran bulan berjalan.
- **Grafik Arus Kas Sederhana:** Grafik perbandingan pemasukan vs pengeluaran (mingguan/bulanan) dan komposisi pengeluaran berdasarkan kategori (Donut Chart).
- **Transaksi Terakhir:** Daftar 5–10 transaksi terbaru dengan akses cepat untuk melihat detail atau mengedit.
- **Quick Add Button (FAB):** Tombol `+` melayang di pojok kanan bawah (mobile) / header (desktop) untuk membuka modal tambah transaksi instan via Alpine.js.

### 4.3. Manajemen Transaksi (Core Feature)
- **Tambah / Edit / Hapus Transaksi:**
  - Tipe: Pemasukan, Pengeluaran, atau Transfer.
  - Nominal (dengan format pemisah ribuan otomatis saat diketik).
  - Pilih Dompet (misal: Tunai, BCA, GoPay).
  - Pilih Kategori (dengan ikon visual).
  - Tanggal & Waktu (default hari ini).
  - Catatan singkat (opsional, misal: `"Beli kopi susu"`).
- **Filter & Pencarian:** Cari berdasarkan catatan, filter berdasarkan rentang tanggal (Hari ini, Minggu ini, Bulan ini, Custom), tipe transaksi, dompet, atau kategori.

### 4.4. Manajemen Dompet / Sumber Dana (Wallets)
Pengguna umum biasanya menyimpan uang di banyak tempat. Fitur ini mendukung:
- Tambah/Edit/Hapus dompet (contoh default: Tunai, Rekening Bank, E-Wallet).
- Saldo awal per dompet.
- **Transfer Antar Dompet:** Memindahkan saldo (misal dari BCA ke GoPay) tanpa terhitung sebagai pengeluaran atau pemasukan baru.

### 4.5. Manajemen Kategori
- **Kategori Bawaan (Default):** Langsung tersedia saat pengguna baru mendaftar agar tidak repot mengatur dari nol:
  - **Pemasukan:** Gaji, Bonus, Hasil Usaha, Uang Saku, Lainnya.
  - **Pengeluaran:** Makan & Minum, Transportasi, Belanja Harian, Tagihan & Pulsa, Hiburan, Kesehatan, Pendidikan, Lainnya.
- **Custom Kategori:** Pengguna dapat menambah kategori sendiri lengkap dengan pilihan warna dan ikon.

### 4.6. Anggaran Bulanan Sederhana (Budgeting)
- Pengguna dapat menetapkan batas maksimal pengeluaran bulanan per kategori (contoh: Makan & Minum maksimal Rp 1.500.000/bulan).
- Dilengkapi Progress Bar visual yang berubah warna (Hijau → Kuning di 80% → Merah jika melebihi 100%).

### 4.7. Laporan & Ekspor Data
- Ringkasan bulanan: Pemasukan, Pengeluaran, dan Net Cashflow (Surplus/Defisit).
- Ekspor riwayat transaksi berdasarkan filter ke format CSV / Excel (dan PDF sederhana jika diperlukan).

---

## 5. Rancangan Database (MySQL - MVP)

Struktur tabel utama yang akan dibuat melalui Laravel Migrations:

- **`users`**  
  `id`, `name`, `email`, `password`, `avatar`, `currency` (default: `IDR`), `created_at`, `updated_at`
- **`wallets`**  
  `id`, `user_id` (FK), `name`, `type` (enum: `cash`, `bank`, `ewallet`, `other`), `balance` (decimal 15,2), `color`, `icon`, `created_at`, `updated_at`
- **`categories`**  
  `id`, `user_id` (FK, nullable untuk kategori default sistem), `name`, `type` (enum: `income`, `expense`), `icon`, `color`, `created_at`, `updated_at`
- **`transactions`**  
  `id`, `user_id` (FK), `wallet_id` (FK), `target_wallet_id` (FK, nullable — khusus transfer), `category_id` (FK, nullable), `type` (enum: `income`, `expense`, `transfer`), `amount` (decimal 15,2), `transaction_date` (date), `note` (string, nullable), `created_at`, `updated_at`
- **`budgets`**  
  `id`, `user_id` (FK), `category_id` (FK), `amount_limit` (decimal 15,2), `month` (tinyint), `year` (smallint), `created_at`, `updated_at`

---

## 6. Kebutuhan Non-Fungsional (NFR)

- **Responsif (Mobile-First):** Navigasi menggunakan Bottom Navigation Bar (gaya Liquid Glass) saat dibuka di layar HP, dan berubah menjadi Sidebar di layar Desktop.
- **Keamanan:** Proteksi CSRF bawaan Laravel, validasi kepemilikan data menggunakan Laravel Policies (user A tidak bisa mengakses/menghapus transaksi user B), dan sanitasi input.
- **Aksesibilitas:** Kontras teks di atas latar Liquid Glass harus tetap tinggi (minimal rasio 4.5:1) agar nyaman dibaca oleh semua kalangan usia.

---

## 7. Roadmap Pengembangan (Tahap MVP)

- **Minggu 1 (Fondasi & Auth):** Setup Laravel 12, Tailwind CSS, Alpine.js, MySQL, Autentikasi, serta setup Design System (warna, font, komponen Liquid Glass dasar).
- **Minggu 2 (Core CRUD):** Migrations & Seeder kategori default, fitur Manajemen Dompet, Manajemen Kategori, dan CRUD Transaksi (termasuk Transfer).
- **Minggu 3 (Dashboard & Budgeting):** Halaman Dashboard, integrasi grafik, fitur Anggaran Bulanan, Filter & Pencarian transaksi, serta Ekspor CSV.
- **Minggu 4 (Polish, 3D & Testing):** Pembuatan Landing Page dengan elemen Three.js, optimasi animasi Alpine.js, pengujian bug (UAT), dan persiapan deployment.

---

## 8. Ide Pengembangan Pasca-MVP (Fase 2)

- Transaksi berulang otomatis (*Recurring Transactions* untuk langganan/kos).
- Scan struk belanja otomatis (OCR).
- Target menabung (*Saving Goals* — misal: Dana Darurat, Beli HP).
- Mode dompet bersama (*Shared Wallet*) untuk keluarga atau pasangan.
