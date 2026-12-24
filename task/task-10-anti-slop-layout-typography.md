# Task 10: Audit Tata Letak, Tipografi & Anti-Font Generik AI (Material You)

**Tujuan:** Merapikan tata letak, ritme grid, skala tipografi, dan penguncian font khas Material You agar bebas dari pola template generik AI tanpa bentrok dengan aturan `impeccable`, `frontend-ui-engineering`, `web-design-guidelines`, maupun `ui-copy-no-slop`.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 3: Sistem Desain — Material You × Liquid Glass × Minimalis)
- Skill Utama: `anti-slop-layout-typography` (`.agent/skills/anti-slop-layout-typography/SKILL.md`)
- Koordinasi Skill: `.agent/rules/skills-routing.md` (`anti-slop-layout-typography` memegang struktur grid, tipografi, dan font; `frontend-ui-engineering` + `web-design-guidelines` memegang aksesibilitas & komponen; `impeccable` hanya untuk polish visual akhir; `ui-copy-no-slop` dari Task 9 tetap dipertahankan tanpa mengubah copy yang sudah bersih)

## Checklist Pengerjaan
- [x] Aktifkan dan ikuti `.agent/skills/anti-slop-layout-typography/SKILL.md` serta pastikan pembagian peran di `.agent/rules/skills-routing.md` dipatuhi agar tidak tumpang tindih dengan skill desain lain.
- [x] Kunci penggunaan **font khas Material You saja** sesuai sistem desain RapCash: `Plus Jakarta Sans` (bobot `400`–`800`) untuk Display, Heading, Body, dan kontrol UI, ditambah `JetBrains Mono` khusus angka nominal, saldo, ID transaksi, dan kolom tabular (`max 2` keluarga font aktif).
- [x] Audit `resources/views/components/font-assets.blade.php`, `tailwind.config.js`, `resources/css/app.css`, serta seluruh Blade/JS/SVG untuk memastikan tidak ada font generik AI (`Inter`, `Roboto`, `Arial`, `Open Sans`, `Poppins`, `Space Grotesk`) yang masuk secara tidak sengaja, termasuk menolak `Roboto` meskipun berasal dari Material klasik.
- [x] Terapkan disiplin tipografi dan keterbacaan pada `resources/css/app.css` dan seluruh view (`welcome.blade.php`, `auth/*`, `dashboard.blade.php`, `wallets/*`, `categories/*`, `transactions/*`, `budgets/*`, `profile/*`):
  - Batasi panjang baris (*measure*) paragraf deskriptif di `max-w-[60ch]` sampai `max-w-[72ch]`.
  - Pasang `text-wrap: balance` pada judul besar dan `text-wrap: pretty` pada paragraf pendukung.
  - Jaga `line-height` judul besar di `1.05`–`1.2`, teks isi di `1.55`–`1.75`, serta `letter-spacing` negatif (`-0.02em` s.d. `-0.03em`) hanya untuk display besar (jangan pada label `12px`–`14px`).
  - Pastikan seluruh nominal uang, saldo, tanggal, dan kolom angka tabel memakai `tabular-nums` (`tabular-nums-money`), serta batasi `uppercase` hanya untuk label pendek 1–3 kata dengan `tracking-wide`.
- [x] Audit tata letak dan grid anti-slop di Landing Page, Auth, dan halaman Workspace/Dashboard:
  - Hindari pola klise *centered hero -> baris logo abu-abu -> 3 kartu fitur simetris -> zig-zag 50/50 -> CTA gradien*, serta pertahankan komposisi asimetris yang terarah.
  - Hilangkan pola *card soup* (kartu bersarang ganda di dalam kartu) dan ganti pemisah daftar/baris yang berlebihan dengan `border-t`/`border-b`, `divide-y`, atau variasi permukaan tonal Material You yang tipis.
  - Pastikan konsistensi sistem radius Material You (`rounded-2xl`–`rounded-3xl` untuk kontainer/kartu utama, `rounded-xl` untuk input/ikon, `rounded-full` untuk kapsul/dock/FAB) serta bebas aksen ungu/indigo neon atau efek *glassmorphism* dekoratif di luar kontrol melayang RapCash.
- [ ] Verifikasi tampilan responsif pada viewport desktop lebar dan mobile kecil (`360px`–`390px`) agar tidak sesak atau overflow horizontal, lalu jalankan `npm run build` tanpa error.
