# Task 9: Pembersihan Emoji Dekoratif & Standarisasi Microcopy UI

**Tujuan:** Menghapus seluruh emoji Unicode dekoratif di antarmuka web dan menerapkan standar penulisan microcopy yang ringkas, jelas, serta bebas pola klise AI di seluruh halaman aplikasi.

## Referensi Skill & PRD
- PRD: `documentation/RapCash.md` (Bagian 3, 4 & 6)
- Skill: `ui-copy-no-slop` (mengacu pada `.agent/rules/skills-routing.md`)

## Checklist Pengerjaan
- [ ] Aktifkan dan ikuti aturan pada `.agent/skills/ui-copy-no-slop/SKILL.md` sebelum menyunting teks atau ikon antarmuka.
- [ ] Pindai dan hapus seluruh emoji Unicode dekoratif pada heading, judul kartu, label navigasi, tombol CTA, badge status, breadcrumb, toast, alert, validasi form, modal, tooltip, empty state, placeholder input, opsi dropdown, header tabel, footer, komentar kode, dan pesan log produksi.
- [ ] Ganti fungsi visual emoji dekoratif dengan komponen ikon SVG proyek (`x-nav-icon`, `x-financial-icon`, atau ikon SVG Heroicons/Lucide dengan ukuran serta ketebalan garis konsisten) dan tambahkan `aria-hidden="true"` pada ikon pendamping teks.
- [ ] Audit dan rapikan copywriting pada Landing Page (`welcome.blade.php`), halaman autentikasi, Dashboard, Dompet, Kategori, Transaksi, Anggaran, dan Profil agar langsung ke fungsi tanpa hiperbola, pola kontras klise, pembuka basa-basi, *em-dash* berlebih, atau tumpukan tiga kata sifat.
- [ ] Standarkan teks tombol agar berbasis tindakan spesifik (seperti `Simpan Perubahan`, `Tambah Dompet`, `Catat Transaksi`, `Coba Lagi`) dan jaga konsistensi bahasa Indonesia pada seluruh kalimat antarmuka.
- [ ] Perbaiki pesan error dan *empty state* agar tenang, informatif, menyebutkan konteks masalah serta langkah berikutnya tanpa tanda seru berlebihan.
- [ ] Lakukan verifikasi akhir dengan memindai ulang seluruh file view/komponen dan JS untuk memastikan nol emoji terselip serta memeriksa `npm run build` selesai tanpa error.
