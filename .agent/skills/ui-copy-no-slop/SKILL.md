---
name: ui-copy-no-slop
description: Use when writing or reviewing UI text, Blade/HTML/JSX/Vue copy, buttons, badges, empty states, alerts, toasts, modals, landing pages, or comments in a web app. Blocks decorative AI-slop emojis and generic AI copywriting patterns.
---

# UI Copy & Anti-Emoji Slop Rules

## 1. Larangan Emoji pada Antarmuka Web
- **Dilarang keras** menaruh emoji Unicode dekoratif (contoh umum: rocket, sparkles, lightbulb, fire, checkmark kotak, tangan menunjuk, bintang, party popper, target, kunci, gembok, dan sejenisnya) di:
  - Heading (`h1`-`h6`), judul kartu, dan label menu/sidebar/tab
  - Tombol, tautan CTA, badge/pill status, dan breadcrumb
  - Pesan *toast*, alert, validasi form, modal, *tooltip*, dan *empty state*
  - Placeholder input, opsi dropdown, header tabel, dan *footer*
  - Komentar kode maupun pesan *log* produksi
- **Pengganti wajib:** Gunakan pustaka ikon SVG yang sudah terpasang di proyek (misalnya Lucide, Heroicons, atau Tabler Icons) dengan ukuran dan ketebalan garis konsisten. Tambahkan `aria-hidden="true"` pada ikon yang sifatnya hanya pendamping teks.
- **Pengecualian:** Emoji hanya boleh dipakai jika (a) pengguna memintanya secara eksplisit, (b) merupakan data/input asli dari user (misalnya chat atau ulasan), atau (c) memang menjadi bagian dari spesifikasi produk.

## 2. Gaya Penulisan UI (*Microcopy*) & Anti-Slop
- **Langsung ke fungsi, tanpa hiperbola.** Hindari kata klise seperti *seamless*, *unlock*, *elevate*, *supercharge*, *game-changer*, *revolusioner*, *solusi terbaik*, *mudah dan cepat*, atau *tingkatkan pengalaman Anda*.
- **Tombol berbasis tindakan spesifik:**
  - Hindari: "Ayo Mulai Sekarang!", "Klik Di Sini!", "Kirim!"
  - Gunakan: "Simpan Perubahan", "Buat Invoice", "Unduh PDF", "Coba Lagi"
- **Pesan error dan *empty state* yang tenang & informatif:** Sebutkan apa yang terjadi dan apa langkah berikutnya tanpa tanda seru berlebihan atau nada terlalu dramatis.
  - Hindari: "Ups! Sepertinya ada sesuatu yang tidak beres!" atau "Belum ada data di sini!"
  - Gunakan: "Gagal memuat transaksi. Periksa koneksi lalu coba lagi." atau "Belum ada reservasi untuk periode ini."
- **Bebas struktur kalimat khas AI:**
  - Hindari pola kontras *"Bukan sekadar X, melainkan Y"* / *"It's not just X, it's Y"*.
  - Hindari pembuka basa-basi (*"Di era digital saat ini..."*, *"Mari jelajahi..."*).
  - Batasi *em-dash* (`—`); pakai titik, koma, atau tanda kurung bila lebih alami.
  - Hindari menumpuk tiga kata sifat berurutan di setiap kartu fitur (*cepat, aman, dan andal*).
- **Konsistensi bahasa:** Jangan mencampur istilah Indonesia dan Inggris secara acak dalam satu kalimat antarmuka kecuali memang istilah teknis baku (misalnya *dashboard*, *login*, *checkout*, *status*).

## 3. Verifikasi Sebelum Selesai
- Periksa file view/komponen yang diubah untuk memastikan tidak ada emoji Unicode terselip di markup UI.
- Baca ulang seluruh heading, tombol, pesan error, dan *empty state*: potong kata promosi yang tidak menambah informasi.
