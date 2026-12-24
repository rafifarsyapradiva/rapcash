# Task 4: Design System & App Layout

**Tujuan:** Menyiapkan sistem desain Material You × Liquid Glass (warna, tipografi, glassmorphism utilities) dan kerangka layout aplikasi mobile-first.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 3: Sistem Desain)
- Skill: `frontend-ui-engineering`, `impeccable`

## Checklist Pengerjaan
- [ ] Konfigurasi Google Fonts: `Plus Jakarta Sans`, `Inter`, dan `JetBrains Mono` (`tabular-nums`).
- [ ] Definisikan palet warna Emerald Green (`#10B981`), Semantic Colors, dan Surface Light/Dark Mode di `tailwind.config.js` / CSS variables.
- [ ] Buat utility classes untuk Liquid Glass (`backdrop-blur`, specular border `rgba(255,255,255,0.35)`, mesh gradient background).
- [ ] Bangun App Shell (`layouts/app.blade.php`) dengan navigasi responsif (Bottom Navigation untuk mobile, Sidebar/Header untuk desktop).
- [ ] Tambahkan Floating Action Button (FAB) `+` untuk Quick Add transaksi dan Toast Notification global via Alpine.js.
