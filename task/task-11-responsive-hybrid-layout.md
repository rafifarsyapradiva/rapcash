# Task 11: Tata Letak Web Hybrid Responsif & Bebas Overflow

**Tujuan:** Merancang dan merapikan tata letak web hybrid (Bento grid, daftar/tabel operasional, dan konten editorial) agar responsif, nyaman dipakai, dan bebas *horizontal overflow* maupun elemen terpotong di semua ukuran layar dari ponsel kecil (`360px`) hingga desktop lebar (`1440px+`).

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 3: Sistem Desain & Responsivitas)
- Skill Utama: `responsive-hybrid-layout` (`.agent/skills/responsive-hybrid-layout/SKILL.md`)
- Koordinasi Skill: `.agent/rules/skills-routing.md` (`responsive-hybrid-layout` memegang adaptasi breakpoint, Grid/Flex/Container Queries, navigasi lintas perangkat, tabel adaptif, `min-h-dvh`, *touch target*, dan anti-overflow; `anti-slop-layout-typography` menjaga font Material You & skala tipografi dari Task 10; `ui-copy-no-slop` menjaga copy tetap bersih dari Task 9; `impeccable` untuk polish visual akhir)

## Checklist Pengerjaan
- [ ] Aktifkan dan ikuti `.agent/skills/responsive-hybrid-layout/SKILL.md` serta pastikan pembagian peran di `.agent/rules/skills-routing.md` dipatuhi agar tidak tumpang tindih dengan skill desain lain.
- [ ] Audit rangka shell aplikasi (`resources/views/layouts/app.blade.php`, `resources/views/layouts/guest.blade.php`, `resources/views/layouts/navigation.blade.php`, dan `resources/views/welcome.blade.php`):
  - Ganti tinggi viewport statis (`min-h-screen` / `h-screen` / `100vh`) menjadi tinggi viewport dinamis (`min-h-dvh`) agar layout tidak terpotong *address bar* Safari iOS maupun Chrome Android.
  - Pastikan transisi navigasi mulus di semua tier perangkat: mobile (`360px–639px`) memakai *bottom dock* / *drawer* dengan `pb-[env(safe-area-inset-bottom)]` dan jarak aman konten bawah (`pb-24 lg:pb-8` atau `pb-28 lg:pb-12`), tablet (`768px–1023px`) tertata 2 kolom seimbang, dan desktop (`1024px+` / `1280px+`) memakai sidebar kiri + pembatas lebar konten (`max-w-7xl` / `max-w-6xl` `mx-auto`) agar tidak melar di layar ultrawide.
- [ ] Terapkan arsitektur layout hybrid di `dashboard.blade.php`, `wallets/index.blade.php`, `categories/index.blade.php`, `transactions/index.blade.php`, `budgets/index.blade.php`, `profile/edit.blade.php`, dan `auth/*`:
  - Gunakan CSS Grid 2D untuk rangka Bento ringkasan & katalog kartu (semua `col-span`/`row-span` kembali ke `col-span-1` di layar kecil) dan Flexbox 1D dengan `flex-wrap` untuk navbar, toolbar, filter, serta grup tombol aksi.
  - Terapkan grid intrinsik (`grid-cols-[repeat(auto-fit,minmax(min(100%,16rem),1fr))]`) atau Container Queries (`@container`) pada komponen ulang-pakai agar tetap proporsional di wadah sempit maupun lebar.
- [ ] Adaptasikan komponen data, form, dan overlay untuk kenyamanan lintas layar:
  - Ubah tabel operasional menjadi *stacked list row* yang ringkas di mobile (memuat info inti & tombol aksi) dan tampilkan tabel penuh dengan angka rata kanan (`text-right tabular-nums`) pada desktop (`md:`/`lg:`); gunakan `overflow-x-auto` hanya sebagai jaring pengaman terakhir pada wrapper tabel teknis.
  - Pastikan form wajib 1 kolom di mobile (`grid-cols-1`) dan hanya memakai 2 kolom (`md:grid-cols-2`) untuk field pendek yang saling terkait.
  - Pastikan seluruh modal (`components/modal.blade.php`, `components/quick-add-modal.blade.php`, serta modal di `wallets/partials/`, `categories/partials/`, `transactions/partials/`, `budgets/partials/`, dan `dashboard/partials/`) nyaman di mobile (*bottom sheet* penuh lebar atau *drawer* mudah dijangkau jempol) dan terpusat (`max-w-lg`) di desktop.
- [ ] Jaga stabilitas *overflow*, media, dan ergonomi sentuh di seluruh tampilan:
  - Pasang `min-w-0`, `break-words`, atau `truncate` pada flex/grid child yang menampung teks panjang, catatan transaksi, email, atau wrapper tabel; hindari menambal overflow dengan `overflow-x-hidden` pada `html`/`body` agar `position: sticky` tetap berfungsi (gunakan `overflow-x-clip` bila perlu).
  - Pastikan seluruh tombol aksi, ikon tutup, dan tautan navigasi mobile memiliki area sentuh minimal `44x44px` (`min-h-11 min-w-11`), field input memakai minimal `text-base sm:text-sm` (`16px` di mobile untuk mencegah auto-zoom Safari iOS), dan media terkunci dengan `aspect-*` + `object-cover` agar bebas *layout shift* (CLS).
- [ ] Lakukan verifikasi lintas viewport pada lebar `360px`, `390px`, `768px`, `1024px–1280px`, dan `1440px+` (`document.documentElement.scrollWidth <= window.innerWidth`, tidak ada teks/badge/header tabel terpotong, dan dock/navbar tidak menutupi konten saat scroll ke bawah), lalu jalankan `npm run build` tanpa error.
