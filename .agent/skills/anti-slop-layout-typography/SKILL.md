---
name: anti-slop-layout-typography
description: Use when designing, scaffolding, or refactoring web UI layouts, grids, CSS/Tailwind typography, font pairings, hero sections, dashboards, or landing pages. Eliminates generic AI layout skeletons, default font habits, and flat typographic hierarchy.
---

# Anti-Slop Layout, Typography & Font Rules

## 1. Prioritas Desain
- Jika proyek sudah memiliki `DESIGN.md`, *brand guide*, atau arah estetika eksplisit (misalnya editorial, brutalist, retro/Y2K, atau minimalist operasional), **ikuti sistem proyek tersebut**. Jangan memaksakan gaya baru yang menabrak identitas yang sudah disepakati.
- Jangan memakai warna aksen ungu/indigo neon atau efek *glassmorphism* dekoratif kecuali diminta secara eksplisit.

## 2. Pemilihan Font (Anti-Default AI)
- **Jangan otomatis memilih** `Inter`, `Roboto`, `Arial`, `Open Sans`, `Poppins`, atau `Space Grotesk` hanya karena paling umum. Gunakan font tersebut hanya jika memang diminta pengguna atau sudah terkunci di *design system* proyek.
- Batasi **maksimal 2 keluarga font** per aplikasi (1 *display/heading* + 1 *body/UI*), ditambah 1 *monospace* opsional khusus kode, ID transaksi, atau angka teknis.
- Pilih karakter font sesuai domain (verifikasi ketersediaan bobot/weight yang dipakai sebelum memasang):

| Jenis Produk / Web App | Heading / Display | Body / UI | Mono Opsional |
| :--- | :--- | :--- | :--- |
| SaaS Operasional, Admin, Dashboard | `Plus Jakarta Sans` atau `DM Sans` (jangan campur efek gradien klise) | `Instrument Sans` atau `IBM Plex Sans` | `IBM Plex Mono` atau `JetBrains Mono` |
| Editorial, Artikel, Profil, Portofolio | `Instrument Serif`, `Newsreader`, atau `Fraunces` | `DM Sans` atau `Source Sans 3` | `JetBrains Mono` |
| Jasa, Properti, Hospitality, Lokal | `Bricolage Grotesque` atau `Lora` | `Public Sans` atau `Source Sans 3` | `IBM Plex Mono` |
| Developer Tool, Dokumentasi, API | `IBM Plex Sans` atau `Geist` | `IBM Plex Sans` atau `Geist` | `Geist Mono` atau `JetBrains Mono` |

## 3. Aturan Tipografi & Keterbacaan
- **Hierarki tegas:** Pastikan selisih ukuran dan bobot antara judul utama, subjudul, teks isi, dan label metadata langsung terbaca tanpa harus memberi warna berbeda pada semuanya.
- **Panjang baris (*measure*):** Batasi paragraf panjang pada `max-w-[60ch]` sampai `max-w-[72ch]`. Jangan biarkan teks artikel membentang penuh di layar lebar `max-w-7xl`.
- **Kerapatan & Wrapping:**
  - Terapkan `text-wrap: balance` pada judul besar dan `text-wrap: pretty` pada paragraf pendukung.
  - Gunakan `line-height` ketat pada judul besar (`1.05`–`1.2`) dan lega pada teks isi (`1.55`–`1.75`).
  - Terapkan `letter-spacing` sedikit negatif (`-0.02em` s.d. `-0.03em`) hanya pada ukuran display besar; jangan terapkan pada teks kecil atau label `12px`–`14px`.
- **Angka wajib sejajar:** Pasang `font-variant-numeric: tabular-nums` (`tabular-nums` di Tailwind) untuk harga, nominal mata uang, saldo, tanggal, timer, dan seluruh kolom angka tabel.
- **Hindari penyalahgunaan `uppercase`:** Batasi teks kapital penuh hanya untuk label pendek (1–3 kata) dengan sedikit `tracking-wide`. Jangan menulis satu kalimat penuh atau tombol panjang dengan huruf kapital semua.

## 4. Anti-Slop Tata Letak & Grid
- **Larang kerangka landing page klise:** Hindari urutan otomatis *centered hero -> baris logo abu-abu -> 3 kartu fitur simetris dengan ikon di kotak bulat -> blok zig-zag 50/50 -> testimoni 3 kolom -> kotak CTA besar bergradien*.
- **Susun berdasarkan fungsi halaman:**
  - **Marketing / Portofolio:** Mulai dari komposisi asimetris (misalnya *split* 7/5 atau judul rata kiri dengan elemen visual penuh di satu sisi), variasi tinggi dan ritme antarbagian (*section* padat diselingi *section* lega), serta jaga *whitespace* terarah.
  - **Dashboard / Workspace:** Utamakan kepadatan informasi yang mudah dipindai, garis pemisah tipis (`border-slate-200` / `divide-y`), kolom angka rata kanan (`text-right`), dan navigasi stabil tanpa ornamen tidak perlu.
- **Anti *Card Soup* (Tumpukan Kotak):**
  - Jangan membungkus setiap blok, daftar, atau baris fitur di dalam kartu `rounded-2xl border shadow-md` yang bersarang (kartu di dalam kartu).
  - Gunakan `border-t`, `border-b`, perubahan warna latar tipis (`surface` ke `surface-muted`), dan spasi antarbaris sebagai pemisah utama.
- **Disiplin kedalaman & radius:** Pilih satu sistem sudut membulat (*sharp* `0–4px`, *balanced* `6–10px`, atau *soft* `12–16px`) dan pertahankan konsisten. Jangan mencampur tombol pil penuh, kartu `rounded-3xl`, dan tabel kotak tajam tanpa alasan hierarki.

## 5. Checklist Verifikasi Sebelum Selesai
- Tidak ada font `Inter` / `Roboto` / `Space Grotesk` yang masuk secara tidak sengaja di konfigurasi CSS/HTML.
- Heading, paragraf, label, dan angka harga/tabel memiliki kontras skala, `tabular-nums`, serta `max-w` baca yang sehat.
- Tidak ada pola kartu bersarang ganda atau 3 kartu ikon simetris yang seharusnya cukup berupa daftar editorial berbatas garis tipis.
- Tampilan tetap utuh dan tidak sesak di layar desktop lebar maupun mobile kecil (360px–390px).
