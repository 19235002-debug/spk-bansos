# Dokumentasi SPK Bansos RT 011/04

Dokumentasi modular untuk **SPK Bansos RT 011/04** — aplikasi web Sistem Pendukung Keputusan seleksi penerima bantuan sosial warga RT 011 / RW 04 Kelurahan Jelambar berbasis **Laravel 12** dan metode **Simple Additive Weighting (SAW)**.

Satu topik per file. Mulai dari jalur baca yang sesuai dengan kebutuhan Anda.

## Contents

- [Jalur Baca](#jalur-baca)
- [Indeks](#indeks)
- [Fakta Cepat](#fakta-cepat)
- [Berkas Terkait](#berkas-terkait)

## Jalur Baca

| Kebutuhan | Baca |
|---|---|
| Menjalankan di lokal, VPS, atau Docker | [SETUP.md](SETUP.md) → [CONFIGURATION.md](CONFIGURATION.md) |
| Memahami arsitektur, alur SAW, dan struktur kode | [ARCHITECTURE.md](ARCHITECTURE.md) → [DEVELOPMENT.md](DEVELOPMENT.md) |
| Melihat seluruh rute web, JSON `/cek-nik`, dan validasi controller | [ROUTES.md](ROUTES.md) |
| Memeriksa skema tabel, migrasi, seeder, dan backup SQLite | [DATABASE.md](DATABASE.md) |
| Mengaudit keamanan autentikasi, RBAC, NIK, dan Nginx | [SECURITY.md](SECURITY.md) |
| Menangani error atau kendala operasional | [TROUBLESHOOTING.md](TROUBLESHOOTING.md) |

## Indeks

| File | Isi |
|---|---|
| [ARCHITECTURE.md](ARCHITECTURE.md) | Topologi sistem, peta komponen, siklus hitung SAW, invarian |
| [SETUP.md](SETUP.md) | Prasyarat, dev lokal, Docker Compose, deploy VPS (`./deploy`), `.htaccess`, login awal |
| [CONFIGURATION.md](CONFIGURATION.md) | Variabel `.env`, pengaturan runtime `settings`, helper `setting()`, prioritas konfigurasi |
| [ROUTES.md](ROUTES.md) | Katalog rute lengkap (`web.php` + `auth.php`), kontrak JSON `/cek-nik`, aturan validasi per modul |
| [DATABASE.md](DATABASE.md) | Backend SQLite/MySQL, daftar migrasi, skema 6 tabel utama, relasi, seeder, backup/restore |
| [SECURITY.md](SECURITY.md) | Autentikasi, `RoleMiddleware`, proteksi enumerasi NIK, kunci otomatis pengajuan warga, hardening Nginx |
| [DEVELOPMENT.md](DEVELOPMENT.md) | Skrip Composer/NPM, pengujian Pest, struktur direktori repo, dan konvensi kode |
| [TROUBLESHOOTING.md](TROUBLESHOOTING.md) | Triage cepat, tabel Gejala → Penyebab → Solusi, pemulihan database & aset |

## Fakta Cepat

- Stack utama: PHP 8.2+ (Docker memakai `php:8.4-fpm-alpine`), Laravel 12, Blade + Alpine.js + Tailwind CSS (Vite), dan SQLite default (`database/database.sqlite` atau `/data/database.sqlite` di Docker).
- Dua peran pengguna: `admin` (Pengurus RT) dan `warga` (Calon Penerima), dipisahkan lewat middleware `role:admin`.
- Empat kriteria default (`C1`–`C4`): Pendapatan (`cost`, `0.35`), Jumlah Tanggungan (`benefit`, `0.25`), Kondisi Rumah (`benefit`, `0.20`), Daya Listrik (`cost`, `0.20`), dengan total bobot wajib `1.00` (`100%`).
- Kuota default di `settings`: `10` penerima utama + `5` penerima cadangan (dapat diubah sewaktu-waktu dari menu Pengaturan).
- Ekspor Excel (`.xlsx` multi-sheet) dibangun langsung di `PerhitunganController` menggunakan `ZipArchive` PHP tanpa dependency eksternal.

## Berkas Terkait

- [`../README.md`](../README.md) — ringkasan proyek dan quick start
- [`../composer.json`](../composer.json) — dependensi PHP dan skrip Composer (`setup`, `dev`, `test`, `docker:*`)
- [`../docker-compose.yml`](../docker-compose.yml) / [`../Dockerfile`](../Dockerfile) — stack produksi & watch Docker
- [`../deploy`](../deploy) — skrip deployment otomatis via SSH/VPS
- [`../.env.example`](../.env.example) / [`../.env.docker.example`](../.env.docker.example) — templat variabel lingkungan
