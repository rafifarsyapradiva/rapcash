# Task 7: Dashboard Ringkasan & Visualisasi

**Tujuan:** Membangun halaman Dashboard utama yang menampilkan total saldo gabungan, ringkasan bulanan, grafik arus kas, dan transaksi terakhir.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 4.2)
- Skill: `frontend-ui-engineering`, `impeccable`, `laravel-best-practices`

## Checklist Pengerjaan
- [ ] Buat `DashboardController` dengan query agregasi yang efisien (hindari N+1).
- [ ] Bangun Kartu Saldo Utama (Material You × Liquid Glass minimalis) dengan fitur Hide/Show Saldo (ikon mata) menggunakan Alpine.js + `localStorage`.
- [ ] Bangun 2 kartu mini Ringkasan Bulan Ini (Total Pemasukan & Total Pengeluaran).
- [ ] Integrasikan Grafik Arus Kas (mingguan/bulanan) dan Donut Chart komposisi pengeluaran per kategori.
- [ ] Tampilkan daftar 5–10 Transaksi Terakhir dengan akses cepat lihat detail/edit.
