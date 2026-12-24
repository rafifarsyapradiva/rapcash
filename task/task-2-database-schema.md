# Task 2: Database Schema, Models & Seeders

**Tujuan:** Merancang dan membuat struktur database relasional untuk User, Dompet, Kategori, Transaksi, dan Anggaran beserta Eloquent Models dan Seeders.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 2 & 4.4–4.5)
- Skill: `laravel-best-practices`, `test-driven-development`

## Checklist Pengerjaan
- [ ] Buat migration untuk tabel `wallets` (user_id, name, type, balance, icon, color).
- [ ] Buat migration untuk tabel `categories` (user_id, name, type [income/expense], icon, color, is_default).
- [ ] Buat migration untuk tabel `transactions` (user_id, wallet_id, target_wallet_id [nullable untuk transfer], category_id, type, amount, note, transaction_date).
- [ ] Buat migration untuk tabel `budgets` (user_id, category_id, amount, month, year).
- [ ] Buat Eloquent Models (`Wallet`, `Category`, `Transaction`, `Budget`) lengkap dengan relasi (`belongsTo`, `hasMany`), `$fillable`, dan `$casts`.
- [ ] Buat `DefaultCategorySeeder` dan `DatabaseSeeder` untuk data awal.
- [ ] Jalankan `php artisan migrate:fresh --seed` dan verifikasi skema di MySQL.
