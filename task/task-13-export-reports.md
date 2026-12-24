# Task 13: Laporan Ringkasan & Ekspor Data Transaksi (CSV)

**Tujuan:** Melengkapi cakupan PRD Bagian 4.7 (*Laporan & Ekspor Data*) agar pengguna dapat meninjau ringkasan arus kas bulanan/terfilter dan mengekspor riwayat transaksi sesuai filter aktif ke file CSV yang aman dan kompatibel dengan Excel.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 4.7: Laporan & Ekspor Data, Bagian 6: Kebutuhan Non-Fungsional)
- Skill: `laravel-best-practices`, `test-driven-development`, `frontend-ui-engineering`, `ui-copy-no-slop`, `code-review-and-quality`
- Koordinasi Skill: `.agent/rules/skills-routing.md`

## Checklist Pengerjaan
- [x] Ekstrak query builder filter transaksi (`TransactionController::index`) menjadi query scope atau helper/action bersama agar daftar transaksi dan ekspor CSV menggunakan logika filter yang konsisten (tanpa duplikasi).
- [x] Buat endpoint ekspor CSV (`GET /transactions/export`, route `transactions.export`) yang dilindungi middleware `auth` & `verified` serta `Gate::authorize('viewAny', Transaction::class)` dan hanya mengambil data milik `request()->user()->id`.
- [x] Implementasikan `StreamedResponse` CSV (UTF-8 BOM `\xEF\xBB\xBF` agar rapi saat dibuka di Microsoft Excel), kolom terstruktur (Tanggal, Tipe, Kategori, Dompet Asal, Dompet Tujuan, Nominal, Mata Uang, Catatan), serta sanitasi sel terhadap **CSV Formula Injection** (prefix apostrof/tab untuk nilai berawalan `=`, `+`, `-`, `@`, `\t`, `\r`).
- [x] Pastikan ekspor berjalan hemat memori dan bebas N+1 (`with(['wallet', 'targetWallet', 'category'])` atau `chunk` / `lazy()`).
- [x] Tambahkan tombol **Ekspor CSV** pada halaman `resources/views/transactions/index.blade.php` yang meneruskan query filter aktif (`search`, `type`, `wallet_id`, `category_id`, `date_preset`, `date_from`, `date_to`), memakai gaya Material You × Liquid Glass, touch target minimal `44x44px`, dan copy bersih (`ui-copy-no-slop`).
- [x] Tulis dan jalankan Feature Tests (TDD) untuk ekspor CSV: tamu diarahkan ke login, filter terapan cocok dengan hasil ekspor, isolasi data antar user, UTF-8 BOM & header kolom benar, serta payload berbahaya (`=SUM(...)`, `+cmd`, `@import`) tersanitasi aman.
- [x] Jalankan `php artisan test`, `php vendor/bin/pint --test`, dan `npm run build` hingga lulus 100%.
