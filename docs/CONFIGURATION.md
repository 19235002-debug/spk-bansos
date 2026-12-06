# Konfigurasi & Pengaturan Runtime

Variabel lingkungan (`.env`) serta pengaturan dinamis yang disimpan di tabel `settings`.

## Contents

- [1. Sumber Konfigurasi & Prioritas](#1-sumber-konfigurasi--prioritas)
- [2. Variabel Lingkungan (`.env`)](#2-variabel-lingkungan-env)
- [3. Variabel Docker (`.env.docker.example`)](#3-variabel-docker-envdockerexample)
- [4. Pengaturan Runtime (`settings` & Helper `setting()`)](#4-pengaturan-runtime-settings--helper-setting)

---

## 1. Sumber Konfigurasi & Prioritas

1. **Lingkungan OS / Container** (mis. blok `environment` di `docker-compose.yml` seperti `APP_OPTIMIZE=1`).
2. **Berkas `.env` / `.env.docker`** untuk konfigurasi infrastruktur (database, session, cache, logging, mail, kunci aplikasi).
3. **Tabel `settings` di database** (dibaca via `setting($key, $default)` atau `Setting::get($key, $default)`) untuk branding instansi, stempel/logo, dan kuota bansos — **berubah langsung dari UI Admin tanpa restart**.

---

## 2. Variabel Lingkungan (`.env`)

| Variabel | Default (`.env.example`) | Fungsi |
|---|---|---|
| `APP_NAME` | `Laravel` | Nama aplikasi fallback Laravel & `VITE_APP_NAME` |
| `APP_ENV` | `local` | Lingkungan (`local`, `staging`, `production`) |
| `APP_KEY` | *(kosong)* | Kunci enkripsi Laravel (`php artisan key:generate`) |
| `APP_DEBUG` | `true` | Tampilkan stack trace (`false` di produksi!) |
| `APP_URL` | `http://localhost` | URL dasar aplikasi |
| `DB_CONNECTION` | `sqlite` | Driver database (`sqlite`, `mysql`, `mariadb`, `pgsql`) |
| `DB_DATABASE` | *(default `database/database.sqlite`)* | Path SQLite atau nama database MySQL/Postgres |
| `SESSION_DRIVER` | `database` | Penyimpanan sesi (`database` di lokal, `file` di `.env.docker.example`) |
| `SESSION_LIFETIME` | `120` | Masa aktif sesi dalam menit |
| `CACHE_STORE` | `database` | Penyimpanan cache (`database` / `file`) |
| `QUEUE_CONNECTION` | `database` | Driver antrean |
| `FILESYSTEM_DISK` | `local` | Disk penyimpanan lokal |
| `BCRYPT_ROUNDS` | `12` | Cost hashing bcrypt untuk password |
| `LOG_CHANNEL` / `LOG_LEVEL` | `stack` / `debug` | Saluran dan level log (`warning` di Docker) |

---

## 3. Variabel Docker (`.env.docker.example`)

Tambahan/penyesuaian khusus kontainer di `.env.docker.example`:

| Variabel | Nilai Default Docker | Fungsi |
|---|---|---|
| `APP_URL` | `http://localhost:8080` | URL publik container Nginx |
| `DB_DATABASE` | `/data/database.sqlite` | Lokasi file SQLite di volume persisten `sqlite` |
| `DB_BUSY_TIMEOUT` | `5000` | Timeout kunci tulis SQLite (ms) |
| `DB_JOURNAL_MODE` | `WAL` | Mode jurnal Write-Ahead Logging untuk konkurensi baca/tulis |
| `DB_SYNCHRONOUS` | `NORMAL` | Sinkronisasi disk SQLite seimbang untuk WAL |
| `SESSION_DRIVER` / `CACHE_STORE` | `file` | Menghindari write contention ke SQLite untuk sesi/cache |
| `APP_OPTIMIZE` | `1` *(di `docker-compose.yml`)* | Menjalankan `php artisan optimize` saat boot kontainer |

---

## 4. Pengaturan Runtime (`settings` & Helper `setting()`)

Seluruh kunci berikut dikelola lewat halaman `/admin/settings` (`SettingController`) dan di-cache selama `3600` detik (`setting_<key>`). Cache otomatis dihapus setiap kali `Setting::set()` dipanggil.

| Kunci | Default (`SettingSeeder`) | Validasi (`SettingController`) | Fungsi |
|---|---|---|---|
| `app_name` | `SPK BANSOS RT 011/04` | `required\|string\|max:255` | Nama aplikasi di navbar & judul halaman |
| `app_tagline` | `SISTEM SELEKSI PENERIMA BANTUAN SOSIAL RT 011/04 JELAMBAR` | `nullable\|string\|max:255` | Subjudul portal |
| `app_description` | Deskripsi program SPK RT 011/04 | — | Deskripsi meta/halaman depan |
| `institution_name` | `PENGURUS RT 011/04 KELURAHAN JELAMBAR` | `nullable\|string\|max:255` | Kop resmi pada Berita Acara A4 & kartu bukti |
| `address` | Alamat Kantor Pengurus RT 011/04 Jelambar | `nullable\|string\|max:500` | Alamat pada kop dokumen & footer |
| `footer_text` | Teks hak cipta 2026 | `nullable\|string\|max:500` | Teks kaki halaman |
| `contact_email` | `admin@jelambar-rt011.id` | `nullable\|email\|max:255` | Kontak email pengurus |
| `contact_phone` | `0812-3456-7890` | `nullable\|string\|max:50` | Kontak telepon/WA pengurus |
| `kuota_utama` | `10` | `required\|integer\|min:1\|max:500` | Batas jumlah penerima utama di `SawService` |
| `kuota_cadangan` | `5` | `required\|integer\|min:0\|max:500` | Batas jumlah penerima cadangan setelah kuota utama |
| `favicon` | `null` | `nullable\|image\|mimes:ico,png,jpg,jpeg,svg\|max:2048` | Disimpan di `public/uploads/settings/favicon_*.ext` |
| `app_logo` | `logo-universitas-bina-sarana-informatika-ubsi.png` | `nullable\|image\|mimes:png,jpg,jpeg,svg\|max:2048` | Disimpan di `public/uploads/settings/logo_*.ext` |
| `stempel_rt` | `uploads/settings/stempel_1791339945.png` | `nullable\|image\|mimes:png,jpg,jpeg,svg\|max:2048` | Stempel digital untuk Berita Acara & kartu bukti |

Tombol **Reset Pengaturan** (`POST /admin/settings/reset`) mengembalikan nilai teks dan kuota (`kuota_utama = 10`, `kuota_cadangan = 5`) ke standar awal tanpa menghapus file gambar yang sudah diunggah.
