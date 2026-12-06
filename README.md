# SPK Bansos RT 011/04

Sistem Pendukung Keputusan (SPK) seleksi penerima bantuan sosial warga RT 011 / RW 04 Kelurahan Jelambar menggunakan metode **Simple Additive Weighting (SAW)**. Dibangun dengan Laravel 12, Blade, Alpine.js, Tailwind CSS, dan SQLite/MySQL.

## Fitur Utama

- **Portal Publik & Cek NIK (`/`, `/cek-nik`):** Ringkasan program, peringkat teratas, dan pengecekan status penerima via 16 digit NIK persis (`throttle:20,1`).
- **Panel Pengurus RT (Admin):**
  - Kelola kriteria dan bobot SAW dengan validasi total bobot wajib `1.00` (`100%`).
  - Kelola data calon penerima (NIK 16 digit, No. KK, pekerjaan, alamat) dan tautkan/buatkan akun warga.
  - Input nilai serentak (*batch matrix*) dengan penanda kolom kosong.
  - Perhitungan SAW otomatis (Matriks $X$, Min/Max, Normalisasi $R$, Skor Preferensi $V_i$, Peringkat & Kuota).
  - Cetak Berita Acara Penetapan A4 berstempel RT, ekspor multi-sheet `.xlsx` tanpa library tambahan, cetak kartu bukti warga, dan pengaturan kuota/identitas RT.
- **Dasbor Warga:** Klaim data via NIK, pengajuan nilai kriteria mandiri, lihat peringkat/status kelayakan, dan cetak kartu bukti/transkrip bansos.

## Kriteria Default (Seeder)

| Kode | Kriteria | Sifat | Bobot |
|---|---|---|---:|
| `C1` | Pendapatan Keluarga per Bulan (Rp) | `cost` | `0.35` |
| `C2` | Jumlah Tanggungan Keluarga (Jiwa) | `benefit` | `0.25` |
| `C3` | Kondisi Rumah (Skor 1–5) | `benefit` | `0.20` |
| `C4` | Daya Listrik Rumah (VA) | `cost` | `0.20` |

Kuota default di menu Pengaturan: **10 penerima utama** dan **5 cadangan**.

## Menjalankan Secara Lokal

Prasyarat: PHP 8.2+, Composer, Node.js 20+, ekstensi `pdo_sqlite` dan `zip`.

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Mode development lengkap (server Laravel + Vite + Queue + Pail):

```bash
composer dev
```

### Akun Default Seeder

- **Admin RT:** `admin@gmail.com` / `password`
- **Akun Warga (25 akun contoh):** mis. `suparno@gmail.com` / `password` (daftar lengkap di `database/seeders/UserSeeder.php`)

## Pengujian & Docker

- Jalankan test suite: `php artisan test` (atau `composer test`)
- Jalankan via Docker: `docker compose up -d --build` -> akses `http://localhost:8080`

## Indeks Dokumentasi (`docs/`)

Pusat dokumentasi: **[docs/README.md](docs/README.md)**

- [Arsitektur & Invarian](docs/ARCHITECTURE.md)
- [Setup Lokal, Docker & Deploy](docs/SETUP.md)
- [Konfigurasi & Runtime Settings](docs/CONFIGURATION.md)
- [Rute, Kontrak `/cek-nik` & Validasi](docs/ROUTES.md)
- [Database, Migrasi & Seeder](docs/DATABASE.md)
- [Keamanan & Hardening](docs/SECURITY.md)
- [Pengembangan, Pengujian & Konvensi](docs/DEVELOPMENT.md)
- [Troubleshooting](docs/TROUBLESHOOTING.md)
