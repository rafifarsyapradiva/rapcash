# Task 12: Testing, Security & Code Review

**Tujuan:** Memastikan seluruh fitur berjalan sesuai PRD melalui automated testing, audit keamanan/otorisasi, dan code review menyeluruh sebelum rilis MVP.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md`
- Skill: `test-driven-development`, `code-review-and-quality`, `laravel-best-practices`

## Checklist Pengerjaan
- [x] Tulis dan jalankan Feature Tests untuk Autentikasi, CRUD Dompet, Transfer Antar Dompet, CRUD Transaksi, dan Kalkulasi Saldo.
- [x] Verifikasi seluruh Policy keamanan data (user tidak bisa mengakses/mengubah data milik user lain).
- [x] Lakukan code review menyeluruh menggunakan skill `code-review-and-quality`.
- [x] Pastikan `php artisan test` lulus 100% dan build produksi (`npm run build`) sukses tanpa warning/error.
