# Portal Resmi SMA Al-Itsbatiyah Darul Ulum Banyuanyar

Website resmi **SMA Al-Itsbatiyah Darul Ulum Banyuanyar** (NPSN: `69774631` — Akreditasi Baik), Kecamatan Palengaan, Kabupaten Pamekasan, Jawa Timur. Dibangun dengan Laravel 13 menggunakan sistem desain editorial modern bernuansa Islami, dukungan penuh 3 bahasa (**Indonesia, Inggris, Arab RTL**), panel admin terpadu, serta optimasi keamanan dan SEO teknis.

---

## Fitur Utama

- **3 Bahasa & Dukungan RTL Penuh (`ID | EN | AR`):** Prefix rute multibahasa (`/id`, `/en`, `/ar`) menggunakan `spatie/laravel-translatable` untuk konten dinamis serta `dir="rtl"` dengan font `IBM Plex Sans Arabic` dan *Tailwind logical properties*.
- **Halaman Publik Lengkap:**
  - **Beranda:** Hero slider otomatis, strip informasi ringkas, sambutan kepala sekolah, program unggulan, prestasi interaktif (modal detail), auto-slider jejak alumni, berita terbaru, dan mitra kerjasama.
  - **Tentang Kami (`/profil`):** Sejarah, visi & misi, pilar karakter siswa, direktori pimpinan/guru/tendik (filter kategori + modal profil & kutipan), serta sarana prasarana.
  - **Program & Ekstrakurikuler (`/program`):** Program unggulan, alur pendidikan harian/tahunan, dan filter ekstrakurikuler.
  - **Prestasi Siswa (`/prestasi`):** Dashboard statistik visual, *Hall of Fame*, pencarian & filter tahun/tingkat/kategori, serta modal detail prestasi.
  - **Artikel & Berita (`/artikel`):** Kategori berita, pencarian, halaman detail artikel dengan sanitasi HTML aman dan tombol berbagi.
  - **Jejak Alumni (`/jejak-alumni`):** Grafik donat & batang sebaran alumni, direktori alumni terverifikasi (filter tahun/status + modal profil lengkap alamat & jenjang pendidikan), serta formulir *Tracer Study* publik dengan moderasi admin.
  - **Kontak & Layanan (`/kontak`):** Info SPMB, FAQ interaktif, kotak keluhan & saran, survei kepuasan layanan, serta peta lokasi.
- **Panel Admin Terpadu (`/admin`):** Dibangun dengan Laravel Blade kustom, mencakup dashboard statistik, halaman khusus **Pengaturan Website** (NPSN, akreditasi, kontak, media sosial), manajemen konten 3 bahasa, manajemen pengguna & role, serta moderasi alumni/keluhan.
- **SEO & Keamanan Produksi:** Meta tags dinamis, `hreflang`, `canonical`, Open Graph, Twitter Card, JSON-LD (`HighSchool`/`EducationalOrganization`, `NewsArticle`, `FAQPage`), `sitemap.xml` otomatis, `robots.txt`, HTTP Security Headers, sanitasi XSS, validasi MIME upload UUID, dan rate limiting (`throttle:5,1`).

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** MySQL / MariaDB (SQLite untuk automated testing)
- **Admin Panel:** Custom Laravel Blade Admin (`/admin`)
- **Frontend:** Laravel Blade, Tailwind CSS v4, Vite 8
- **Packages:** `spatie/laravel-translatable`, `spatie/laravel-sitemap`

---

## Instalasi Lokal (Development)

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone https://github.com/msbachriy-apps/smai-duba-portal.git
   cd smai-duba-portal
   ```

2. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Salin konfigurasi environment & buat application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan koneksi database di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=smai
   DB_USERNAME=root
   DB_PASSWORD=
   FILESYSTEM_DISK=public
   ```

5. **Jalankan migrasi, seeder, dan symlink storage:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan server development:**
   ```bash
   npm run dev
   php artisan serve
   ```
   *(Untuk build aset produksi secara lokal: `npm run build`)*

---

## Panduan Deployment ke Server Produksi (VPS / Shared Hosting)

### 1. Checklist `.env` Produksi
Pastikan nilai berikut diatur dengan benar pada file `.env` di server produksi:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-sekolah-anda.sch.id
FILESYSTEM_DISK=public
LOG_LEVEL=error
```

### 2. Perintah Build & Caching Produksi
Jalankan urutan perintah berikut setelah upload / pull kode di server:
```bash
composer install --optimize-autoloader --no-dev
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 3. Pengaturan Permission Folder (Linux / VPS)
Pastikan web server (`www-data` atau user hosting) memiliki izin tulis pada `storage/` dan `bootstrap/cache/`:
```bash
chmod -R 775 storage bootstrap/cache
```
Pastikan *Document Root* web server (Nginx / Apache) diarahkan langsung ke folder **`public/`** (bukan root proyek).

---

## Kredensial Default Admin & Catatan Keamanan

- **URL Panel Admin:** `https://domain-sekolah-anda.sch.id/admin`
- **Email:** `admin@smai.sch.id`
- **Password:** `password`

> **PENTING (Keamanan):** Segera login ke `/admin` dan **ubah password default** di atas pada deployment pertama kali sebelum website diakses publik.

---

## Pengujian (Testing)

Jalankan rangkaian automated test untuk memverifikasi keamanan, rute 3 bahasa, cache, dan panel admin:
```bash
php artisan test
```
