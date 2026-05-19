# Website Yayasan Fajar

Website resmi **Yayasan Fajar** berbasis **CodeIgniter 4** (PHP 8.2+). Arsitektur **MVC + Service Layer** dengan halaman publik untuk pengunjung dan mode admin untuk mengelola konten langsung di website (inline edit) serta dashboard analytics.

---

## Daftar isi

1. [Teknologi](#teknologi)
2. [Instalasi](#instalasi)
3. [Alur akses pengunjung (user)](#alur-akses-pengunjung-user)
4. [Alur akses admin](#alur-akses-admin)
5. [Struktur folder proyek](#struktur-folder-proyek)
6. [Routing](#routing)
7. [Filter & middleware](#filter--middleware)
8. [Migration database](#migration-database)
9. [Seeder](#seeder)
10. [Controller](#controller)
11. [Model](#model)
12. [Service](#service)
13. [Konfigurasi penting](#konfigurasi-penting)
14. [View (tampilan)](#view-tampilan)
15. [Edit inline di website](#edit-inline-di-website)
16. [Helper](#helper)
17. [Asset & upload](#asset--upload)
18. [Keamanan](#keamanan)
19. [Perintah CLI berguna](#perintah-cli-berguna)
20. [Deployment](#deployment)

---

## Teknologi

| Layer | Stack |
|--------|--------|
| Backend | PHP 8.2+, CodeIgniter 4.7 |
| Database | MySQL / MariaDB (MySQLi) |
| Frontend | Tailwind CSS (CDN), CSS/JS minified di `public/assets/` |
| Auth admin | Session + `password_hash` (bcrypt) |
| Cache | CI4 file cache (home payload, page cache) |

---

## Instalasi

### Prasyarat

- PHP 8.2 atau lebih baru (ekstensi: `intl`, `mbstring`, `json`, `mysqlnd`)
- Composer
- MySQL / MariaDB
- Web server dengan document root ke folder **`public/`** (Laragon, XAMPP, Nginx, Apache)

### Langkah

```bash
# 1. Clone / salin proyek
cd yayasanfajar

# 2. Dependensi PHP
composer install

# 3. Environment
copy env .env          # Windows
# cp env .env          # Linux/macOS

# 4. Edit .env — contoh:
# app.baseURL = 'http://localhost:8080/'
# database.default.hostname = localhost
# database.default.database = yayasanfajar
# database.default.username = root
# database.default.password =
# database.default.DBDriver = MySQLi

# 5. Buat database kosong di MySQL, lalu:
php spark migrate
php spark db:seed DatabaseSeeder

# 6. Jalankan server development
php spark serve
```

Buka `http://localhost:8080/` (sesuaikan dengan `app.baseURL` di `.env`).

### Akun admin default

Dibuat otomatis oleh migration `AddAdminUserAccount`:

| Field | Nilai |
|--------|--------|
| URL login | `/admin/login` |
| Email | `admin@gmail.com` |
| Password | `admin1234` |

**Wajib ganti password** setelah deploy production (update langsung di tabel `users` atau tambahkan fitur ubah password).

> Login admin **tidak** ditampilkan sebagai tombol di navbar untuk pengunjung umum. Admin membuka `/admin/login` secara manual.

---

## Alur akses pengunjung (user)

Diagram alur utama untuk pengunjung **tanpa login**:

```mermaid
flowchart TD
    Start([Kunjungan website]) --> Home["/ — Beranda"]
    Home --> Nav{Menu navbar}

    Nav -->|Beranda| Home
    Nav -->|Tentang / Visi| HomeAnchor["/ — anchor #tentang #visi-misi"]
    Nav -->|Program| ProgList["/program"]
    Nav -->|Kontak| Kontak["/kontak"]
    Nav -->|Artikel| ArtList["/artikel"]
    Nav -->|Donasi| Donasi["/donasi"]

  Home -->|Scroll section| HomeAnchor
  ProgList --> ProgDetail["/program/{slug}"]
  ArtList --> ArtDetail["/artikel/{slug}"]
  ArtList --> ArtRead["Baca artikel"]

  Kontak -->|Form POST| KontakSave["Simpan pesan kontak"]
  Donasi -->|Form POST| DonasiSave["Simpan data donasi"]

  KontakSave --> Kontak
  DonasiSave --> Donasi
```

### Ringkasan halaman publik

| URL | Controller | Keterangan |
|-----|------------|------------|
| `/` | `HomeController::index` | Landing: hero, tentang, visi-misi, program, testimoni, CTA, artikel unggulan |
| `/program` | `ProgramController::index` | Daftar program |
| `/program/{slug}` | `ProgramController::show` | Detail satu program |
| `/artikel` | `ArticleController::index` | Daftar artikel + featured |
| `/artikel/{slug}` | `ArticleController::show` | Detail artikel |
| `/donasi` | `DonationController::index` | Halaman donasi |
| `POST /donasi` | `DonationController::store` | Kirim form donasi |
| `/kontak` | `ContactController::index` | Halaman kontak + peta |
| `POST /kontak` | `ContactController::store` | Kirim pesan kontak |

Setiap kunjungan **GET** halaman publik (status 200) dicatat oleh `AnalyticsFilter` ke tabel `page_analytics` (tanpa mengganggu response jika gagal).

---

## Alur akses admin

```mermaid
flowchart TD
    LoginPage["GET /admin/login"] -->|POST email + password| Attempt["AuthController::attempt"]
    Attempt -->|Gagal| LoginPage
    Attempt -->|Berhasil| HomeAdmin["Redirect ke / — mode admin aktif"]

    HomeAdmin --> NavAdmin["Navbar: Analytics + Logout"]
    HomeAdmin --> Inline["Tombol pensil di konten — popup edit inline"]
    NavAdmin --> Analytics["GET /admin — Dashboard analytics"]
    NavAdmin --> Logout["POST /admin/logout"]

    Inline --> API["POST admin/inline/load | save | delete"]
    API --> Reload["Reload halaman setelah simpan/hapus"]

    Analytics --> CRUD["Opsional: CRUD klasik di /admin/programs, articles, ..."]
```

### Perilaku setelah login

1. Session menyimpan `admin_id`, `admin_name`, `admin_last_activity`.
2. Redirect ke **`/`** (bukan dashboard).
3. Class `yf-admin-mode` aktif di `<body>`; tombol edit (ikon pensil) muncul di elemen yang dikonfigurasi.
4. Link **Analytics** menuju `/admin` (statistik traffic).
5. **Logout** via `POST /admin/logout` (CSRF).

### Edit konten

| Cara | Lokasi |
|------|--------|
| **Inline (utama)** | Klik ikon pensil di halaman publik saat sudah login |
| **CRUD admin** | `/admin/programs`, `/admin/articles`, dll. (cadangan / manajemen bulk) |
| **Featured artikel** | `/admin/articles/featured` |

---

## Struktur folder proyek

```
yayasanfajar/
├── app/
│   ├── Config/           # Routes, Filters, InlineEdit, App, Database, ...
│   ├── Controllers/      # Controller publik
│   ├── Controllers/Admin/  # Controller panel admin
│   ├── Database/
│   │   ├── Migrations/   # Skema & perubahan DB
│   │   └── Seeds/        # Data awal
│   ├── Filters/          # Middleware custom
│   ├── Helpers/          # admin, article, donation
│   ├── Models/           # Eloquent-style CI4 models
│   ├── Services/         # Logika bisnis
│   └── Views/            # Template PHP
├── public/               # Document root (WAJIB)
│   ├── index.php         # Front controller
│   ├── assets/           # CSS, JS, gambar statis
│   └── uploads/          # File upload (dibuat runtime)
├── writable/             # Cache, log, session (permission 775)
├── vendor/               # Composer (jangan commit jika pakai CI di repo — atau commit sesuai kebijakan tim)
├── env                   # Template environment
├── .env                  # Konfigurasi lokal (JANGAN commit ke GitHub)
├── composer.json
└── spark                 # CLI CodeIgniter
```

---

## Routing

Definisi utama: `app/Config/Routes.php`. Auto-routing **dimatikan** (`setAutoRoute(false)`).

### Publik

| Method | URI | Handler | Filter route |
|--------|-----|---------|----------------|
| GET | `/` | `HomeController::index` | `pagecache` (global) |
| GET | `/donasi` | `DonationController::index` | — |
| POST | `/donasi` | `DonationController::store` | `csrf` |
| GET | `/artikel` | `ArticleController::index` | — |
| GET | `/artikel/(:segment)` | `ArticleController::show/$1` | — |
| GET | `/program` | `ProgramController::index` | `pagecache` |
| GET | `/program/(:segment)` | `ProgramController::show/$1` | `pagecache` |
| GET | `/kontak` | `ContactController::index` | — |
| POST | `/kontak` | `ContactController::store` | `csrf` |

### Admin (`namespace` → `App\Controllers\Admin`)

| Method | URI | Handler | Filter |
|--------|-----|---------|--------|
| GET | `admin/login` | `AuthController::login` | `guestOnly` |
| POST | `admin/login` | `AuthController::attempt` | `guestOnly`, `loginThrottle`, `csrf` |
| POST | `admin/logout` | `AuthController::logout` | `adminAuth`, `csrf` |
| POST | `admin/inline/load` | `InlineEditController::load` | `adminAuth` |
| POST | `admin/inline/save` | `InlineEditController::save` | `adminAuth` |
| POST | `admin/inline/delete` | `InlineEditController::delete` | `adminAuth` |
| GET | `admin` | `DashboardController::index` | `adminAuth` |
| GET/POST | `admin/programs...` | `ProgramController` | `adminAuth` (+ `csrf` pada POST) |
| GET/POST | `admin/articles...` | `ArticleController` | `adminAuth` |
| GET/POST | `admin/testimonials...` | `TestimonialController` | `adminAuth` |
| GET/POST | `admin/settings` | `SettingController` | `adminAuth` |
| GET/POST | `admin/legal-docs...` | `LegalDocController` | `adminAuth` |

Cek daftar lengkap:

```bash
php spark routes
```

---

## Filter & middleware

Konfigurasi: `app/Config/Filters.php`.

### Alias filter custom

| Alias | Class | Fungsi |
|--------|--------|--------|
| `adminAuth` | `App\Filters\AdminAuthFilter` | Wajib session `admin_id`; timeout sesi 30 menit |
| `guestOnly` | `App\Filters\GuestOnlyFilter` | Redirect ke `/` jika sudah login |
| `loginThrottle` | `App\Filters\LoginThrottleFilter` | Max 5 percobaan login / menit per IP+email |
| `analytics` | `App\Filters\AnalyticsFilter` | Catat page view (GET, status 200) |
| `secureStrict` | `App\Filters\SecureHeadersStrictFilter` | Header keamanan tambahan |

### Filter global

**Before setiap request:**

- `csrf` — kecuali: `admin/login`, `admin/inline/load`
- `invalidchars`

**After setiap request:**

- `analytics`
- `secureheaders` (framework)
- `secureStrict`

**Per URI:**

- `pagecache` — before: `/`, `program`, `program/*`

### Urutan eksekusi (ringkas)

```
Request → required before → global before (csrf, invalidchars) → route filters (adminAuth, dll.)
       → Controller → global after (analytics, headers) → response
```

---

## Migration database

Jalankan berurutan dengan `php spark migrate`:

| File migration | Isi |
|----------------|-----|
| `2026-04-26-170000_CreateUsersTable` | Tabel `users` (admin) |
| `2026-04-26-170100_CreateProgramsTable` | Tabel `programs` |
| `2026-04-26-170200_CreateArticlesTable` | Tabel `articles` |
| `2026-04-26-170300_CreateTestimonialsTable` | Tabel `testimonials` |
| `2026-04-26-170400_CreateSettingsTable` | Tabel `settings` (konten landing, footer, kontak, CTA, dll.) |
| `2026-04-26-170500_CreateLegalDocsTable` | Tabel `legal_docs` |
| `2026-04-26-170600_CreateDonationsTable` | Tabel `donations` |
| `2026-05-02-160000_AddIsPublishedColumns` | Kolom publish pada konten |
| `2026-05-02-210000_AddLandingSectionFields` | Field landing (hero, about, dll.) |
| `2026-05-02-220000_AddTestimonialCarouselFields` | Field carousel testimoni |
| `2026-05-15-070000_AddCtaBannerSettings` | Pengaturan banner CTA |
| `2026-05-16-100000_AddContactPageFields` | Field halaman kontak |
| `2026-05-16-110000_AddFooterSettings` | Footer |
| `2026-05-16-120000_AddArticleFeaturedFields` | Artikel featured |
| `2026-05-16-130000_AddArticleAuthorField` | Penulis artikel |
| `2026-05-16-140000_AddDonationPageFields` | Halaman donasi |
| `2026-05-17-110000_AddAdminUserAccount` | User admin default |
| `2026-05-17-120000_CreatePageAnalyticsTable` | Tabel `page_analytics` |

Rollback satu langkah: `php spark migrate:rollback`  
Status: `php spark migrate:status`

---

## Seeder

| Seeder | File | Isi |
|--------|------|-----|
| `DatabaseSeeder` | `app/Database/Seeds/DatabaseSeeder.php` | Memanggil seeder di bawah |
| `InitialSeeder` | `InitialSeeder.php` | Settings & data dasar |
| `ProgramPillarsSeeder` | `ProgramPillarsSeeder.php` | Program contoh |
| `TestimonialCarouselSeeder` | `TestimonialCarouselSeeder.php` | Testimoni contoh |

Seeder opsional (jalankan manual jika perlu):

- `ArticleGridSeeder`, `FeaturedArticleSeeder`, `DonationPageSeeder`

```bash
php spark db:seed DatabaseSeeder
php spark db:seed ArticleGridSeeder
```

---

## Controller

### Publik (`app/Controllers/`)

| File | Tanggung jawab |
|------|----------------|
| `BaseController.php` | Base class controller |
| `HomeController.php` | Beranda; cache payload + ETag |
| `ProgramController.php` | List & detail program |
| `ArticleController.php` | List & detail artikel |
| `DonationController.php` | Halaman & simpan donasi |
| `ContactController.php` | Halaman & simpan pesan kontak |

### Admin (`app/Controllers/Admin/`)

| File | Tanggung jawab |
|------|----------------|
| `BaseAdminController.php` | Layout admin, helper view |
| `AuthController.php` | Login, logout |
| `DashboardController.php` | Analytics dashboard |
| `InlineEditController.php` | API JSON load/save/delete inline |
| `ProgramController.php` | CRUD program |
| `ArticleController.php` | CRUD artikel + atur featured |
| `TestimonialController.php` | CRUD testimoni |
| `SettingController.php` | Edit pengaturan global |
| `LegalDocController.php` | CRUD dokumen legal |

---

## Model

| Model | Tabel | Kegunaan |
|--------|--------|----------|
| `UserModel` | `users` | Akun admin |
| `ProgramModel` | `programs` | Program yayasan |
| `ArticleModel` | `articles` | Artikel berita |
| `TestimonialModel` | `testimonials` | Testimoni |
| `SettingModel` | `settings` | Satu baris pengaturan situs |
| `DonationModel` | `donations` | Data donasi dari form |
| `LegalDocModel` | `legal_docs` | Dokumen legal (PDF/link) |
| `ContactMessageModel` | `contact_messages` | Pesan dari form kontak |

---

## Service

| Service | File | Fungsi |
|---------|------|--------|
| `AuthService` | Login/logout, verifikasi password |
| `ContentService` | Agregasi data beranda (`home_payload_v3` cache) |
| `InlineEditService` | Load/save/delete target inline edit |
| `AnalyticsService` | Rekam & agregasi analytics dashboard |
| `UploadService` | Upload gambar ke `public/uploads/{folder}/` |
| `SlugService` | Generate slug unik artikel/program |

---

## Konfigurasi penting

| File | Keterangan |
|------|------------|
| `app/Config/App.php` | Base URL, locale, timezone |
| `app/Config/Database.php` | Koneksi DB (override via `.env`) |
| `app/Config/Routes.php` | Semua route |
| `app/Config/Filters.php` | Middleware global & alias |
| `app/Config/Security.php` | CSRF token name/header |
| `app/Config/InlineEdit.php` | Definisi target & field editor inline |
| `app/Config/Autoload.php` | Autoload helpers: `article`, `donation`, `admin` |
| `app/Config/Cache.php` | Driver cache |

---

## View (tampilan)

### Layout

| File | Penggunaan |
|------|------------|
| `app/Views/layout/main.php` | Layout publik: navbar, footer, modal inline admin, `YF_INLINE_EDIT` JS config |

### Halaman (`app/Views/pages/`)

| File | Halaman |
|------|---------|
| `home.php` | Beranda (include banyak komponen) |
| `programs.php` | Daftar program |
| `program_detail.php` | Detail program |
| `articles.php` | Daftar artikel |
| `article_detail.php` | Detail artikel |
| `donation.php` | Donasi |
| `contact.php` | Kontak |

### Komponen publik (`app/Views/components/`)

| Komponen | Section / fungsi |
|----------|------------------|
| `navbar.php` | Navigasi + menu admin (Analytics, Logout) |
| `footer.php` | Footer |
| `hero.php` | Hero beranda — inline target `hero` |
| `about.php` | Tentang — target `about` |
| `visi_misi.php` | Visi & misi |
| `program_landing_block.php` | Kartu program di beranda — target `program` |
| `program.php` | Section program (legacy/landing) |
| `testimonial.php` | Carousel testimoni — target `testimonial` |
| `cta_banner.php` | Banner CTA — target `cta` |
| `featured_article.php` | Artikel unggulan — target `article` |
| `articles_grid.php` | Grid artikel — target `article` |
| `articles_hero.php` | Hero halaman artikel |
| `article_card.php` | Kartu artikel |
| `article_detail_hero.php` | Hero detail artikel |
| `article_detail_body.php` | Isi artikel |
| `articles_related.php` | Artikel terkait |
| `donation_hero.php` | Hero donasi |
| `donation_main.php` | Form donasi |

### Komponen admin di frontend

| File | Fungsi |
|------|--------|
| `admin_field_edit.php` | Tombol pensil (`data-edit-target`, `data-entity-id`) |
| `admin_inline_modal.php` | Popup form edit + CSRF |
**Penting:** Gunakan helper `admin_field_edit([...])` — **jangan** `$this->include('admin_field_edit', [...])` karena parameter kedua `include()` di CI4 adalah opsi cache, bukan data view.

### Panel admin (`app/Views/admin/`)

- `layout/main.php` — layout dashboard
- `auth/login.php` — form login
- `dashboard/index.php` — analytics
- `programs/`, `articles/`, `testimonials/`, `settings/`, `legal_docs/` — CRUD views

---

## Edit inline di website

### Target yang dikonfigurasi (`app/Config/InlineEdit.php`)

| Target | Sumber data | `entity` | Hapus? |
|--------|-------------|----------|--------|
| `hero` | `settings` | — | Tidak |
| `about` | `settings` | — | Tidak |
| `cta` | `settings` | — | Tidak |
| `contact_address` | `settings` | — | Tidak |
| `contact_phone` | `settings` | — | Tidak |
| `contact_email` | `settings` | — | Tidak |
| `contact_map` | `settings` | — | Tidak |
| `program` | `programs` | `program` | Ya |
| `testimonial` | `testimonials` | `testimonial` | Ya |
| `article` | `articles` | `article` | Ya (baru: `entity_id=0`) |

### API inline (harus login)

| Endpoint | Method | Body utama |
|----------|--------|------------|
| `admin/inline/load` | POST | `target`, `entity_id` (opsional) |
| `admin/inline/save` | POST | `target`, `entity_id`, field form + file |
| `admin/inline/delete` | POST | `target`, `entity_id` |

JavaScript: `public/assets/js/site.min.js` — membaca `window.YF_INLINE_EDIT` dari layout.

---

## Helper

| Helper | File | Fungsi |
|--------|------|--------|
| `admin` | `app/Helpers/admin_helper.php` | `is_admin()`, `admin_field_edit()`, `admin_edit_url()` |
| `article` | `app/Helpers/article_helper.php` | Format tanggal, URL artikel, dll. |
| `donation` | `app/Helpers/donation_helper.php` | Utilitas halaman donasi |

---

## Asset & upload

| Path | Isi |
|------|-----|
| `public/assets/css/site.min.css` | Gaya custom (admin mode, komponen) |
| `public/assets/js/site.min.js` | Nav mobile, carousel, inline edit modal |
| `public/assets/img/` | Logo & gambar statis |
| `public/uploads/` | Upload runtime: `settings/`, `programs/`, `articles/`, `testimonials/` |

Path relatif disimpan di DB (mis. `uploads/programs/abc.jpg`); di view di-resolve dengan `base_url()`.

---

## Keamanan

- **CSRF** pada form POST publik dan hampir semua POST admin.
- **Session admin** dengan idle timeout 30 menit (`AdminAuthFilter`).
- **Rate limit login** 5x/menit (`LoginThrottleFilter`).
- **Password** disimpan sebagai `password_hash` (bcrypt).
- **Header keamanan** via filter framework + `SecureHeadersStrictFilter`.
- File `.env` berisi rahasia — **jangan** di-commit ke GitHub; gunakan `env` sebagai template.

---

## Perintah CLI berguna

```bash
php spark serve              # Development server
php spark migrate            # Jalankan migration
php spark migrate:status     # Status migration
php spark db:seed DatabaseSeeder
php spark cache:clear        # Bersihkan cache (setelah ubah konten/settings)
php spark routes             # Daftar route
```

---

## Deployment

1. Document root web server → folder **`public/`**.
2. Set `CI_ENVIRONMENT = production` di `.env`.
3. Nonaktifkan toolbar debug di production.
4. Pastikan `writable/` dan `public/uploads/` writable oleh PHP.
5. Aktifkan HTTPS; set `app.forceGlobalSecureRequests = true` jika full HTTPS.
6. Ganti password admin default.
7. Opsional: Redis sebagai cache driver untuk traffic tinggi (`app/Config/Cache.php`).

### Nginx (ringkas)

```nginx
root /path/to/yayasanfajar/public;
index index.php;
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
location ~ \.php$ {
    include fastcgi_params;
    fastcgi_pass unix:/run/php/php8.2-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
}
```

---

## Lisensi

Proyek ini memakai [CodeIgniter 4](https://codeigniter.com) (MIT). Konten dan branding Yayasan Fajar milik pemilik yayasan.

---

**Pertanyaan atau kontribusi:** buka issue di repository GitHub setelah push proyek ini.
