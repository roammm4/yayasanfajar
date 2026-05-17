# Yayasan Fajar - CI4 Production Template

Website Yayasan Fajar dibangun dengan CodeIgniter 4 (PHP 8+) menggunakan pola MVC + Service Layer.

## Fitur utama

- Public website:
  - Landing single-page scroll (`/`)
  - Halaman donasi (`/donasi`)
  - Daftar artikel (`/artikel`) dan detail (`/artikel/{slug}`)
  - Detail program (`/program/{slug}`)
- Admin private:
  - Login di `/admin/login` (tanpa tombol login di frontend)
  - Dashboard statistik
  - CRUD Program, Artikel, Testimoni, Settings, Legal Docs
- Security:
  - CSRF protection
  - Session-based auth + bcrypt
  - Login rate limiting
  - Strict security headers
- Performance:
  - Page cache untuk route public
  - Data cache via service layer
  - Cache-Control + ETag header
  - Asset CSS/JS minified

## Setup cepat

1. Install dependency:

```bash
composer install
```

2. Copy env:

```bash
copy env .env
```

3. Atur DB di `.env`:

```ini
database.default.hostname = localhost
database.default.database = yayasanfajar
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

4. Jalankan migration dan seed:

```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

5. Jalankan server:

```bash
php spark serve
```

## Default admin

- URL: `/admin/login`
- Email: `admin@yayasanfajar.org`
- Password: `Admin123!@#`

Segera ganti password setelah login pertama.

## Runbook operasional

- Clear cache:

```bash
php spark cache:clear
```

- Cek route:

```bash
php spark routes
```

- Cek migration status:

```bash
php spark migrate:status
```

## Catatan deployment (Apache/Nginx)

- Root web server wajib diarahkan ke folder `public`.
- Aktifkan gzip compression.
- Aktifkan keep-alive.
- Pastikan PHP OPcache aktif.
- Gunakan Redis sebagai cache driver pada high traffic.

### Nginx rekomendasi ringkas

- `gzip on;`
- `keepalive_timeout 65;`
- `client_max_body_size 10m;`
- `try_files $uri $uri/ /index.php?$query_string;`

## Struktur penting

- `app/Controllers`: public + admin controllers
- `app/Models`: model per entitas
- `app/Services`: auth/content/upload/slug logic
- `app/Views/layout`: layout public
- `app/Views/components`: komponen section public
- `app/Views/admin`: layout dan module admin
- `app/Filters`: auth guard, throttle, secure headers
