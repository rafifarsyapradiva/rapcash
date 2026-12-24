# Task 4: Design System & App Layout

**Tujuan:** Menyiapkan sistem desain Material You × Liquid Glass (iOS 26/27) × Minimalis (warna, tipografi, glassmorphism utilities tanpa mesh blob berlebih) dan kerangka layout aplikasi mobile-first.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 3: Sistem Desain)
- Skill: `frontend-ui-engineering`, `impeccable`

## Checklist Pengerjaan
- [ ] Konfigurasi Google Fonts: `Plus Jakarta Sans` (400–800) dan `JetBrains Mono` (`tabular-nums`).
- [ ] Definisikan palet warna Emerald Green (`#10B981`), Semantic Colors, dan Surface Light/Dark Mode di `tailwind.config.js` / CSS variables.
- [ ] Buat utility classes untuk kanvas solid minimalis bersih (`#F6FAF7` / `#091410` tanpa mesh gradient/blob), permukaan Liquid Glass (`backdrop-blur` + `saturate`), dan tombol melayang blur natural (`rounded-full`).
- [ ] Bangun App Shell (`layouts/app.blade.php`) dengan navigasi responsif (Floating Bottom Navigation Liquid Glass untuk mobile, Sidebar/Header bersih untuk desktop).
- [ ] Tambahkan Floating Action Button (FAB) `+` bergaya Liquid Glass melayang untuk Quick Add transaksi dan Toast Notification global via Alpine.js.
