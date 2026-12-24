# Task 14: Verifikasi Browser Lintas Viewport, UAT MySQL & Kesiapan Rilis

**Tujuan:** Menutup seluruh verifikasi visual responsif yang tersisa dari Task 10 dan Task 11 di browser nyata, melakukan User Acceptance Testing (UAT) end-to-end dengan database MySQL, serta memastikan aplikasi siap dirilis ke environment produksi.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 2: Tech Stack MySQL, Bagian 3: Sistem Desain, Bagian 4: Fitur Utama MVP, Bagian 6: NFR)
- Skill: `responsive-hybrid-layout`, `anti-slop-layout-typography`, `web-design-guidelines`, `impeccable`, `code-review-and-quality`
- Koordinasi Skill: `.agent/rules/skills-routing.md`

## Checklist Pengerjaan
- [x] Jalankan server lokal (`php artisan serve` + Vite/build) dan lakukan inspeksi browser pada seluruh rute utama (`/`, `/login`, `/register`, `/dashboard`, `/wallets`, `/categories`, `/transactions`, `/budgets`, `/profile`) di viewport `360px`, `390px`, `768px`, `1024px–1280px`, dan `1440px+`:
  - Pastikan `document.documentElement.scrollWidth <= window.innerWidth` di setiap halaman (bebas horizontal overflow).
  - Pastikan bottom dock, FAB Quick Add, sidebar, modal bottom sheet mobile, serta tabel desktop vs stacked list row mobile tidak saling menutupi atau terpotong.
  - Pastikan Console & Network browser bebas error JS/404, WebGL Three.js Landing Page (beserta fallback CSS/reduced-motion) dan Chart.js Dashboard tampil mulus di Light Mode & Dark Mode.
- [x] Perbarui status checklist verifikasi yang tersisa pada `task/task-10-anti-slop-layout-typography.md` dan `task/task-11-responsive-hybrid-layout.md` setelah audit browser lulus.
- [x] Lakukan UAT end-to-end pada database **MySQL** (XAMPP / phpMyAdmin):
  - Jalankan `php artisan migrate:fresh --seed` dan `php artisan storage:link`.
  - Uji alur akun baru (`Register` → auto-seed dompet `Tunai` & 13 kategori default) dan akun demo (`demo@rapcash.com`).
  - Uji alur CRUD Dompet, Transfer Antar Dompet, Quick Add & Edit/Hapus Transaksi, Anggaran Bulanan (termasuk toast peringatan >= 80%), Filter & Ekspor CSV, serta Update Profil & Upload/Hapus Avatar.
- [x] Verifikasi kesiapan konfigurasi rilis produksi: pastikan `.env.example` akurat, `APP_DEBUG=false` & cache Laravel (`config:cache`, `route:cache`, `view:cache`) tidak bermasalah saat diuji.
- [x] Jalankan regresi final `php artisan test`, `php vendor/bin/pint --test`, dan `npm run build` hingga lulus 100% tanpa warning/error.
