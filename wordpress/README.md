# CISF WordPress Migration Package (CESGS UNAIR–Inspired)

Paket perombakan website **Center of Islamic Social Finance (CISF)** (`cisf.or.id`) dari **Nuxt + Blogger API + Vercel** menjadi **WordPress** dengan desain **UI/UX akademik modern menyerupai CESGS UNAIR**.

## Struktur Folder
- `cisf-cesgs/` — Custom WordPress Theme (`CISF Academic — CESGS-Inspired`)
  - **Desain:** Light-first institutional research center palette (Emerald `#0F4C3A`, Navy `#0B2545`, Gold `#D4A024` / `#EEBA4B`), font lokal **Montserrat**, header 2 tingkat (Utility Bar + Sticky Nav + Search + ID/EN Switcher).
  - **Beranda Eksekutif (`front-page.php`):** Hero Carousel, Impact Metrics Bar, About/Mandate Split, 4 Core Pillars, Publications Spotlight, Research Programs, Latest Articles, Interactive Data Dashboard Preview, Webinar YouTube Video Theater, Instagram Highlights, Partners Strip (UNAIR, UNESA, BRIN, LPDP, BPDP, CISF), CTA Band, dan Footer Institusional + Back to Top.
  - **Template Khusus:** About CISF (`template-about.php`), Vision & Mission (`template-vision-mission.php`), dan Statistics Dashboard interaktif dengan **Chart.js** (`template-statistics.php`).
  - **Dukungan Migrasi Blogger:** Otomatis mengekstrak gambar pertama `<img>` dari konten HTML Blogger sebagai thumbnail kartu jika *Featured Image* belum di-set.
- `cisf-cesgs-theme.zip` — File zip tema siap upload langsung lewat `wp-admin → Appearance → Themes → Add New → Upload Theme`.
- `migration/cisf-blogger-to-wordpress.xml` — File **WXR 1.2** siap import (berisi **163 post Blogger asli** + 1 halaman arsip draft + 3 halaman template utama CISF + kategori lengkap).
- `migration/README-MIGRATION.md` — Hasil audit DNS aktual `cisf.or.id` & panduan deploy ke **Hostinger** maupun **Clouden** tanpa memutus email `@cisf.or.id`.
- `migration/wp-config-portability-snippet.php` — Snippet opsional untuk staging / perpindahan antar hosting.

## Portabilitas Hosting (Hostinger & Clouden)
- **Zero Build Step:** CSS & JS murni, font dibundel lokal (tanpa perlu Node.js/npm di server).
- **Zero Page-Builder Lock-in:** Bekerja mulus di **Hostinger (hPanel/LiteSpeed)** maupun **Clouden (cPanel/DirectAdmin/LiteSpeed)**.
- **Zero Hardcoded Domain:** Semua URL memakai fungsi WordPress standar (`home_url()`, `get_template_directory_uri()`).
- **Bilingual ID/EN Built-in:** Pengalih bahasa otomatis tersedia tanpa plugin berbayar.

> **Catatan Deployment GitHub:** Agar situs Nuxt lama yang masih aktif di Vercel (`cisf-id/cisf` branch `main`) tidak langsung terganggu sebelum hosting WordPress selesai dikonfigurasi, disarankan mem-push folder ini ke **branch baru** (mis. `wordpress-migration`) atau **repository baru** (mis. `cisf-id/cisf-wordpress`).
