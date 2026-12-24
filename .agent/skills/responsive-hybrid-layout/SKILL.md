---
name: responsive-hybrid-layout
description: Use when building, structuring, or fixing responsive cross-device and hybrid web layouts (CSS Grid + Flexbox, Bento + editorial/data tables, desktop sidebar to mobile bottom nav/drawer, container queries, viewport height, overflow, and tablet/mobile breakpoints).
---

# Responsive Hybrid Layout Rules (All Devices)

## 1. Arsitektur Layout Hybrid (Grid + Flexbox + Container Queries)
- **CSS Grid untuk struktur 2D & Bento:** Gunakan `grid` untuk rangka halaman, panel ringkasan (Bento grid asimetris dengan `col-span`/`row-span`), dan katalog kartu. Pastikan semua span kembali wajar (`col-span-1`) di layar kecil.
- **Flexbox untuk alur 1D:** Gunakan `flex` untuk navbar, toolbar, grup tombol aksi, badge, dan baris filter. Tambahkan `flex-wrap` pada baris tombol/chip yang rawan sesak di mobile.
- **Campuran zona fungsional:** Jangan memaksakan satu pola ke seluruh halaman. Padukan sesuai bobot data—misalnya baris atas Bento ringkasan metrik, bagian tengah tabel/daftar bergaris tipis (`divide-y`), dan panel samping detail atau form.
- **Grid intrinsik & Container Queries:**
  - Untuk galeri/kartu otomatis tanpa lompatan breakpoint kaku, gunakan pola `grid-cols-[repeat(auto-fit,minmax(min(100%,16rem),1fr))]`.
  - Gunakan Container Queries (`@container`—bawaan Tailwind v4, atau via plugin `@tailwindcss/container-queries` di Tailwind v3) untuk komponen yang dipakai ulang di tempat berbeda (misal widget di dalam sidebar sempit vs area konten utama lebar).

## 2. Breakpoint Mobile-First & Navigasi Hybrid
Rancang dari lebar terkecil ke terbesar tanpa melompati transisi tablet:

| Tier Perangkat | Rentang Lebar | Pola Navigasi & Rangka Utama |
| :--- | :--- | :--- |
| Mobile kecil & standar | 360px – 639px | 1 kolom; **bottom navigation** (maks 4–5 menu inti) atau **slide-over drawer** untuk menu sekunder |
| Phablet / Landscape | 640px – 767px (`sm:`) | 1–2 kolom ringan; toolbar mulai sejajar dengan `flex-wrap` |
| Tablet | 768px – 1023px (`md:`) | 2 kolom seimbang; **icon-rail / collapsible sidebar** atau tab horizontal yang bisa digeser |
| Laptop standar | 1024px – 1279px (`lg:`) | Sidebar kiri penuh + area konten utama hybrid (Bento 3–4 kolom atau split 8/4) |
| Desktop lebar & ultrawide | 1280px+ (`xl:` / `2xl:`) | Konten dibatasi `max-w-7xl` (atau `max-w-[1440px]` untuk dashboard data padat) dengan `mx-auto` agar tidak melar berlebihan |

- **Area aman mobile:** Jika memakai *bottom nav* atau sticky footer di mobile, wajib tambahkan `pb-[env(safe-area-inset-bottom)]` pada bar navigasi dan beri `pb-24 lg:pb-8` pada area konten utama agar baris paling bawah tidak tertutup.

## 3. Adaptasi Komponen Data, Form & Overlay
- **Tabel ke daftar/kartu di mobile:**
  - Desktop (`md:`/`lg:`): tabel penuh dengan kolom angka rata kanan (`text-right tabular-nums`), header lengket bila panjang, dan aksi rapi di kanan.
  - Mobile: ubah tiap baris menjadi *stacked list row* yang memuat info kunci saja (judul, status, nominal, tombol aksi) atau sembunyikan kolom sekunder lewat *expandable detail*. Gunakan `overflow-x-auto` hanya sebagai jaring pengaman terakhir untuk tabel teknis yang memang wajib geser horizontal (misal rekap akuntansi lebar).
- **Form adaptif:** Wajib 1 kolom di mobile; gunakan 2 kolom (`grid-cols-1 md:grid-cols-2`) hanya untuk field pendek yang saling terkait (misal tanggal mulai & selesai).
- **Modal & panel aksi:** Modal terpusat (`max-w-lg`) di desktop, beralih menjadi *bottom sheet* penuh lebar (sudut atas membulat) atau *fullscreen drawer* di mobile dengan header/tombol simpan mudah dijangkau jempol.

## 4. Stabilitas Viewport, Overflow & Kenyamanan Sentuh
- **Tinggi viewport dinamis:** Gunakan `min-h-dvh` (`100dvh`), bukan `h-screen` / `100vh` polos, agar layout tidak terpotong *address bar* Safari iOS atau Chrome Android.
- **Anti *horizontal overflow*:**
  - Pasang `min-w-0` pada flex child atau grid child yang menampung teks panjang, URL, email, nama file, atau wrapper tabel.
  - Beri `break-words` atau `truncate` dengan jelas pada string tanpa spasi.
  - Jangan menambal bug overflow dengan `overflow-x-hidden` pada `body`/`html` (mematahkan `position: sticky`). Perbaiki elemen penyebabnya; gunakan `overflow-x-clip` hanya jika ada ornamen visual keluar batas.
- **Media bebas *layout shift* (CLS):** Selalu kunci rasio gambar dan *embed* video dengan `aspect-video`, `aspect-[4/3]`, atau `aspect-square` disertai `object-cover`.
- **Ergonomi sentuh & iOS zoom fix:**
  - Ukuran target sentuh minimal `44x44px` (`min-h-11 min-w-11`) untuk tombol, ikon tutup, dan tautan navigasi mobile.
  - Gunakan minimal `text-base` (`16px`) pada `<input>`, `<select>`, dan `<textarea>` di mobile (`text-base sm:text-sm`) supaya Safari iOS tidak melakukan *auto-zoom* saat field diketik.
- **Spacing cair:** Gunakan padding kontainer bertahap (`px-4 sm:px-6 lg:px-8`) atau `clamp()` untuk padding bagian besar dan judul agar transisi antar ukuran layar terasa halus.

## 5. Checklist Verifikasi Lintas Perangkat
- Cek pada 5 lebar viewport: `360px`, `390px`, `768px`, `1024px–1280px`, dan `1440px+`.
- Pastikan tidak ada scroll horizontal liar (`document.documentElement.scrollWidth <= window.innerWidth`).
- Pastikan tidak ada teks terpotong di tombol, badge, maupun header tabel, serta sticky navbar/bottom bar tidak menutupi konten atau form saat *scroll* sampai bawah.
