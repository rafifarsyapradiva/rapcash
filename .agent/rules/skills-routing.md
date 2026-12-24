# Skills Routing Rules (Hemat Token & Anti-Bentrok)

Gunakan skill di `.agent/skills/` secara selektif sesuai fase pekerjaan. **Jangan** membaca atau memuat semua skill sekaligus untuk satu prompt.

## 1. Pemetaan Fase ke Skill

| Jenis Pekerjaan / Scope | Skill yang Diaktifkan | Fokus Utama |
| :--- | :--- | :--- |
| Backend Laravel (Controller, Model, Eloquent, Migrasi, Form Request, Queue, API, Service/Action) | `laravel-best-practices` | Pencegahan N+1, indexing DB, validasi, struktur arsitektur Laravel |
| Membangun UI & Frontend (Blade, Tailwind CSS, Alpine.js, Vue.js, React, layout, form) | `frontend-ui-engineering` + `web-design-guidelines` | Komponen bersih, WCAG 2.1 AA, keyboard focus (`focus-visible`), ARIA, Core Web Vitals |
| Merancang halaman baru, mengatur grid, tipografi, atau memilih pasangan font | `anti-slop-layout-typography` (+ `frontend-ui-engineering` / `web-design-guidelines`) | Membuang struktur centered hero/kartu simetris klise, menetapkan font dan skala baca |
| Membangun/merapikan layout hybrid (Bento + tabel/list), navigasi desktop-ke-mobile, responsif semua device, bug overflow/`100dvh`/`sticky` | `responsive-hybrid-layout` (+ `frontend-ui-engineering` bila membangun komponen baru) | Stabilitas breakpoint 360px sampai 1440px+, Grid/Flex/Container Queries, tabel adaptif, touch target, dan bebas overflow |
| Audit visual akhir (`/critique`, `/audit`, `/polish`) | `impeccable` | Penyempurnaan detail visual, warna, dan konsistensi komponen |
| Teks UI, tombol, *empty state*, dan larangan emoji dekoratif | `ui-copy-no-slop` | Menghapus emoji UI dan gaya bahasa klise khas AI |
| Review akhir, refactor, perbaikan bug kritis, atau sebelum commit | `code-review-and-quality` + `code-simplification` | Kualitas kode, penyederhanaan abstraksi berlebih, verifikasi build/test |
| Menulis test otomatis atau fitur dengan logika bisnis berisiko (billing, auth, webhook) | `test-driven-development` | Alur test-first dan verifikasi perilaku sebelum dianggap selesai |

## 2. Aturan Prioritas & Pencegahan Bentrok

1. **Aturan proyek menang:** Konvensi arsitektur, versi framework, dan instruksi eksplisit di workspace selalu mengalahkan aturan umum dari skill eksternal.
2. **Pembagian peran UI:** Saat membuat tampilan, `anti-slop-layout-typography` mengatur komposisi grid, tata letak, tipografi, dan pemilihan font; `frontend-ui-engineering` dan `web-design-guidelines` mengatur struktur kode serta aksesibilitas; `impeccable` dipakai pada tahap *critique/audit/polish* estetika visual; dan `ui-copy-no-slop` menjaga teks serta ikonografi tetap bersih agar tidak tumpang tindih.
3. **Tugas kecil tanpa skill:** Untuk perbaikan typo, edit 1–2 baris, atau tanya-jawab konsep singkat, **lewati** pemuatan skill agar konteks tetap ringan.
4. **Wajib verifikasi:** Sebelum menyatakan tugas kode selesai, cantumkan bukti cek aktual (hasil test, build, atau pengecekan error) sesuai prinsip `code-review-and-quality`.
