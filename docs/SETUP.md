# Setup & Deployment

Panduan menjalankan **SPK Bansos RT 011/04** di mesin lokal, server VPS/hosting, dan Docker Compose. Detail variabel lingkungan ada di [CONFIGURATION.md](CONFIGURATION.md).

## Contents

- [1. Prasyarat](#1-prasyarat)
- [2. Pengembangan Lokal (Native)](#2-pengembangan-lokal-native)
- [3. Docker Compose (Produksi / Staging)](#3-docker-compose-produksi--staging)
  - [Menjalankan Kontainer](#menjalankan-kontainer)
  - [Inisialisasi Otomatis (`docker/entrypoint.sh`)](#inisialisasi-otomatis-dockerentrypointsh)
  - [Volume Persisten & Watch Mode](#volume-persisten--watch-mode)
- [4. Server VPS dengan Skrip `./deploy`](#4-server-vps-dengan-skrip-deploy)
- [5. Shared Hosting Apache (`.htaccess`)](#5-shared-hosting-apache-htaccess)
- [6. Login Awal & Verifikasi](#6-login-awal--verifikasi)

---

## 1. Prasyarat

| Jalur | Kebutuhan |
|---|---|
| Lokal (Native) | PHP 8.2+ (ekstensi `pdo_sqlite`, `zip`, `mbstring`, `xml`), Composer 2, Node.js 20+ & NPM |
| Docker | Docker Engine 24+, Docker Compose v2+ |
| VPS / Hosting | PHP 8.2+, Composer, Git, Node.js/NPM (untuk build aset `public/build`) |

---

## 2. Pengembangan Lokal (Native)

```bash
git clone <url-repositori> spk-bansos
cd spk-bansos

composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

Menjalankan server development:

```bash
# Opsi A: hanya HTTP server Laravel
php artisan serve

# Opsi B: lengkap (Laravel server + queue listener + Pail log + Vite HMR)
composer dev
```

*(Tersedia juga `composer setup` yang menjalankan `composer install`, membuat `.env`, `key:generate`, `migrate --force`, `npm install`, dan `npm run build` dalam satu perintah.)*

---

## 3. Docker Compose (Produksi / Staging)

`Dockerfile` memakai multi-stage build 4 tahap:
1. `assets` (`node:22-alpine`): menjalankan `npm ci && npm run build`.
2. `vendor` (`composer:2`): instalasi dependensi PHP `--no-dev --optimize-autoloader`.
3. `app` (`php:8.4-fpm-alpine`): memasang `pdo_sqlite` & `zip`, menyalin kode dan hasil build Vite, serta menyiapkan `docker/entrypoint.sh`.
4. `web` (`nginx:alpine`): melayani HTTP di port `80` (dipetakan ke `8080` host) dengan konfigurasi `docker/nginx.conf`.

### Menjalankan Kontainer

```bash
cp .env.docker.example .env.docker   # opsional, untuk menyesuaikan APP_URL/env produksi
docker compose up -d --build
```

Aplikasi aktif di `http://localhost:8080`.

Perintah cepat via Composer:

```bash
composer docker:up        # build & jalankan background
composer docker:down      # hentikan kontainer
composer docker:logs      # lihat log service app
composer docker:shell     # masuk shell kontainer app
composer docker:artisan -- migrate:status
composer docker:fresh     # down -v lalu up --build (hapus volume!)
```

### Inisialisasi Otomatis (`docker/entrypoint.sh`)

Saat kontainer `app` boot:
1. Menyalin `.env.docker.example` ke `.env` bila belum ada.
2. Menghasilkan `APP_KEY` otomatis jika kosong.
3. Membuat `/data/database.sqlite` dan mengatur kepemilikan `www-data` untuk `storage`, `bootstrap/cache`, `/data`, dan `public/uploads`.
4. Menjalankan `php artisan migrate --force`.
5. Menjalankan `php artisan db:seed --force` **hanya jika tabel `users` masih kosong (`0` baris)**.
6. Membuat symlink `public/storage` bila belum ada dan menjalankan `php artisan optimize` jika `APP_OPTIMIZE=1`.

### Volume Persisten & Watch Mode

| Volume / Path | Fungsi |
|---|---|
| `sqlite` → `/data` | Menjaga `database.sqlite` tetap awet saat container rebuild |
| `uploads` → `/var/www/html/public/uploads` | Menyimpan `favicon`, `app_logo`, dan `stempel_rt` unggahan admin |
| `storage` → `/var/www/html/storage/app` | Menyimpan file internal aplikasi |

`docker-compose.yml` juga mendefinisikan blok `develop.watch` (sinkronisasi otomatis untuk `app/`, `routes/`, `config/`, `resources/views/` dan rebuild saat `composer.json`, `resources/js`, `resources/css`, atau `Dockerfile` berubah).

---

## 4. Server VPS dengan Skrip `./deploy`

Skrip bash `./deploy` di root proyek mengotomatiskan pembaruan aplikasi di server Linux/VPS:

```bash
# Persiapan pertama kali di server:
cp .env.example .env
# Edit .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://domain-anda
php artisan key:generate
php artisan migrate --seed
chmod +x deploy

# Setiap kali tarik pembaruan dari GitHub (origin/main):
./deploy
```

Tahapan yang dijalankan `./deploy`:
1. `php artisan down` (mode pemeliharaan).
2. `git fetch origin main && git pull origin main`.
3. `composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev`.
4. `npm ci && npm run build` (karena `public/build` dikecualikan dari Git).
5. `php artisan migrate --force`.
6. `php artisan optimize:clear && config:cache && route:cache && view:cache`.
7. `chmod -R 775 storage bootstrap/cache`.
8. `php artisan up`.

---

## 5. Shared Hosting Apache (`.htaccess`)

- `.htaccess` di root proyek meneruskan permintaan non-aset ke folder `public/`.
- `public/.htaccess` menangani *front controller* Laravel (`index.php`).
- Pastikan folder `public/build` sudah dibuild lokal/CI dan diunggah bila server hosting tidak memiliki Node.js, serta folder `storage/`, `bootstrap/cache/`, `database/` (jika pakai SQLite), dan `public/uploads/` dapat ditulis oleh proses PHP.

---

## 6. Login Awal & Verifikasi

1. Verifikasi health endpoint: `GET /up` (mengembalikan HTTP `200`).
2. Cek halaman depan `/` dan fitur `/cek-nik?nik=3173010101700001`.
3. Masuk di `/login` menggunakan akun seeder default:
   - **Admin RT:** `admin@gmail.com` / `password`
   - **Contoh Warga:** `suparno@gmail.com` / `password` (daftar lengkap di `database/seeders/UserSeeder.php`)
4. **Wajib di lingkungan produksi:** segera ubah password `admin@gmail.com` dan akun warga default setelah login pertama.
