# Panduan Migrasi & Hosting WordPress CISF (`cisf.or.id`)

Dokumen ini berisi hasil **audit DNS/hosting aktual** domain `cisf.or.id` serta panduan lengkap memindahkan website dari **Nuxt + Blogger + Vercel** ke **WordPress** yang **portabel 100% di Hostinger maupun Clouden**.

---

## 1. Hasil Identifikasi Domain & Hosting Aktual (`cisf.or.id`)

| Komponen | Hasil Pemeriksaan Langsung | Keterangan |
| --- | --- | --- |
| **Nameserver (NS)** | `ns21.fastcloudns.my.id`, `ns22.fastcloudns.my.id` | **Bukan** nameserver default Hostinger (`dns-parking.com`) dan **bukan** default Clouden (`ns1/ns2.clouden.id`). Infrastruktur DNS dikelola lewat panel nameserver FastCloudNS (domain terdaftar melalui jalur **PT Exabytes Network Indonesia**). |
| **A Record (`cisf.or.id`)** | `216.198.79.1` | Saat ini mengarah ke **Vercel** (proyek `cisf-s-projects/cisf`, redirect `307` → `www.cisf.or.id`). |
| **CNAME (`www.cisf.or.id`)** | `95b343661c8551ff.vercel-dns-017.com` | Saat ini mengarah ke **Vercel**. |
| **MX (Email)** | `mx1.mxfilter.net` (10), `mx2.mxfilter.net` (10), `mx3.mxfilter.net` (20) | Menggunakan layanan email/filter cluster **NameCrane / DirectAdmin** (`sg-shared01.dapanel.net`). |
| **TXT (SPF)** | `v=spf1 a mx ip4:160.30.208.11 include:spf.mxyeet.net ~all` | Otentikasi pengiriman email domain `@cisf.or.id` (mis. `cs@cisf.or.id`). |
| **Sumber Konten Lama** | **Blogger API v3** (`4260199836165782297` / `cisfpage.blogspot.com`) | Menggunakan env var `BLOGGER_API_KEY` & `BLOGGER_BLOG_ID` di Vercel. |
| **Repository GitHub** | `https://github.com/cisf-id/cisf` (branch `main`) | Aplikasi Nuxt (Node.js `24.x`). |

> **⚠️ Penting soal Email `@cisf.or.id`!**  
> Saat memindahkan web ke **Hostinger** atau **Clouden**, **JANGAN** menghapus atau menimpa record `MX` (`mx1–mx3.mxfilter.net`) dan `TXT` SPF kecuali Anda memang sengaja memindahkan layanan email juga. Cukup ubah **A Record (`@`)** dan **CNAME (`www`)** ke IP server hosting WordPress baru!

---

## 2. Kompatibilitas WordPress: Hostinger vs Clouden

Vercel **tidak** mendukung PHP/MySQL untuk WordPress secara native. Sebaliknya, **keduanya — Hostinger maupun Clouden — mendukung penuh WordPress**:

| Fitur | Hostinger | Clouden (`clouden.id`) | Kompatibilitas Tema `cisf-cesgs` |
| --- | --- | --- | --- |
| Panel Kontrol | hPanel | cPanel / DirectAdmin | ✅ Tidak bergantung panel tertentu |
| Web Server | LiteSpeed + LSCache | LiteSpeed | ✅ Ringan, CSS/JS murni tanpa build Node.js |
| PHP | PHP 7.4 – 8.3+ | PHP 7.4 – 8.3+ | ✅ Kompatibel PHP 7.4+ s/d 8.4 |
| Database | MySQL / MariaDB | MySQL / MariaDB | ✅ Menggunakan query standar WordPress (`WP_Query`) |
| Page Builder | Tidak wajib | Tidak wajib | ✅ Nol ketergantungan Elementor/Divi/Avada |
| URL & Domain | Dinamis (`home_url()`) | Dinamis (`home_url()`) | ✅ Zero hardcoded URL — mudah pindah hosting kapan saja |
| SSL | Auto-SSL (Let's Encrypt) | Auto-SSL (Let's Encrypt) | ✅ Otomatis mengikuti `is_ssl()` |

---

## 3. Langkah Setup WordPress (Berlaku untuk Hostinger **maupun** Clouden)

### A. Siapkan WordPress
1. **Di Hostinger (hPanel):** *Websites → Add Website → WordPress* → masukkan domain `cisf.or.id`.
2. **Di Clouden (cPanel / DirectAdmin):** *Softaculous Apps Installer → WordPress → Install* → pilih domain `cisf.or.id` dan protokol `https://`.
3. Catat login `wp-admin` yang dibuat.

### B. Arahkan DNS ke Hosting WordPress (Tanpa Memutus Email!)
Jika tetap memakai DNS di `fastcloudns.my.id`:
1. Ubah **A Record** `@` (`cisf.or.id`) dari `216.198.79.1` → **IP Server Hostinger atau Clouden**.
2. Ubah **CNAME** `www` dari `95b343661c8551ff.vercel-dns-017.com` → `cisf.or.id` (atau gunakan A Record IP yang sama).
3. **Pertahankan** seluruh record `MX` (`mx1–3.mxfilter.net`) dan `TXT` (`v=spf1 a mx ip4:160.30.208.11 include:spf.mxyeet.net ~all`).
4. *(Alternatif)* Jika ingin mengganti nameserver ke Hostinger (`ns1/ns2.dns-parking.com`) atau Clouden (`ns1/ns2.clouden.id`), **salin dulu** semua record `MX` & `TXT` tersebut ke Zone Editor hosting baru sebelum mengganti NS.

### C. Upload & Aktifkan Tema `cisf-cesgs`
1. Masuk ke `https://cisf.or.id/wp-admin`.
2. Buka **Appearance → Themes → Add New → Upload Theme**.
3. Pilih file **`cisf-cesgs-theme.zip`**, klik **Install Now → Activate**.

### D. Import Seluruh Konten Blogger → WordPress (1 Klik!)
File **`migration/cisf-blogger-to-wordpress.xml`** berisi:
- **163 post Blogger asli** dari `cisfpage.blogspot.com` lengkap dengan tanggal asli, slug, HTML, dan kategori (`Publication`, `Research`, `Article`, `Webinar`, `About Us`).
- **3 halaman utama** yang otomatis terhubung ke template custom:
  - `about-cisf` → *CISF About Page*
  - `vision-mission` → *CISF Vision & Mission*
  - `statistics` → *CISF Statistics Dashboard* (Chart.js interaktif)
- **1 halaman arsip draft** (`What is CISF?` asli dari Blogger).

Cara import:
1. Di `wp-admin`, buka **Tools → Import → WordPress → Install Now → Run Importer**.
2. Upload file **`migration/cisf-blogger-to-wordpress.xml`**.
3. Pilih author (`cisf-admin` atau akun admin Anda), **centang** *Download and import file attachments* bila ingin menyalin media, lalu klik **Submit**.

### E. Finalisasi Pengaturan Penting
1. **Permalinks:** *Settings → Permalinks* → pilih **Post name** (`/%postname%/`) → **Save Changes**.
2. **Homepage:** *Settings → Reading* → *Your homepage displays* → pilih **Your latest posts** (file `front-page.php` otomatis tampil sebagai beranda eksekutif CISF!).
3. **Kontak & Media Sosial:** *Appearance → Customize → CISF Contact & Socials* untuk mengedit alamat, nomor WA, email, Instagram, YouTube, dan LinkedIn tanpa menyentuh kode.
4. **Menu Kustom (opsional):** Header dan Footer sudah memiliki menu otomatis lengkap dengan dropdown & pengalih bahasa **ID / EN**. Jika ingin mengatur manual, buat menu di *Appearance → Menus* dan pasangkan ke lokasi *Primary Navigation*.
5. **Pindah antara Hostinger ↔ Clouden di masa depan:** cukup backup database + `wp-content/` (mis. plugin *All-in-One WP Migration* atau *Duplicator*), restore di hosting satunya, lalu arahkan A Record — tema `cisf-cesgs` tidak perlu diubah satu baris pun!
