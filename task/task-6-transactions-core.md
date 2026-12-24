# Task 6: Manajemen Transaksi (Core Feature)

**Tujuan:** Membangun fitur inti pencatatan transaksi (< 10 detik) dengan modal cepat Alpine.js, pemformatan nominal otomatis, serta filter & pencarian.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 4.3)
- Skill: `laravel-best-practices`, `frontend-ui-engineering`, `test-driven-development`

## Checklist Pengerjaan
- [ ] Buat `TransactionController`, Form Request validation, dan `TransactionPolicy`.
- [ ] Implementasikan logika pembaruan saldo dompet otomatis saat transaksi dibuat, diubah, atau dihapus (`DB::transaction`).
- [ ] Bangun Modal Quick Add Transaksi via Alpine.js (Tipe: Pemasukan/Pengeluaran/Transfer, Nominal dengan pemisah ribuan otomatis, Dompet, Kategori, Tanggal, Catatan).
- [ ] Bangun halaman Daftar Transaksi lengkap dengan pencarian catatan dan filter (rentang tanggal, tipe, dompet, kategori).
- [ ] Pastikan UX input cepat dan responsif di perangkat mobile.
