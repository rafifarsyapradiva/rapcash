# Task 5: Manajemen Dompet & Kategori

**Tujuan:** Mengimplementasikan fitur CRUD Dompet (Sumber Dana), Transfer Antar Dompet, dan Manajemen Kategori Pemasukan/Pengeluaran.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 4.4 & 4.5)
- Skill: `laravel-best-practices`, `test-driven-development`

## Checklist Pengerjaan
- [ ] Buat `WalletController`, Form Request validation, dan `WalletPolicy` (otorisasi milik user).
- [ ] Bangun UI daftar dompet (Tunai, Bank, E-Wallet) dengan kartu minimalis Material You & tombol aksi Liquid Glass melayang.
- [ ] Implementasikan fitur Transfer Antar Dompet (mengurangi saldo dompet asal, menambah saldo dompet tujuan secara atomik menggunakan `DB::transaction`).
- [ ] Buat `CategoryController`, Form Request validation, dan `CategoryPolicy`.
- [ ] Bangun UI manajemen kategori dengan pilihan ikon visual dan warna.
