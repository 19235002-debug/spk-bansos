# Pengembangan, Pengujian & Konvensi Kode

Skrip build/test, cakupan pengujian Pest, struktur direktori proyek, dan konvensi kode **SPK Bansos RT 011/04**.

## Contents

- [1. Skrip Composer & NPM](#1-skrip-composer--npm)
- [2. Pengujian Otomatis (`tests/`)](#2-pengujian-otomatis-tests)
- [3. Struktur Direktori Utama](#3-struktur-direktori-utama)
- [4. Konvensi Kode](#4-konvensi-kode)

---

## 1. Skrip Composer & NPM

| Perintah | Fungsi |
|---|---|
| `composer setup` | Instal dependensi PHP & JS, siapkan `.env`, generate key, migrasi, build Vite |
| `composer dev` | Menjalankan paralel: `php artisan serve`, `queue:listen`, `pail`, `npm run dev` |
| `composer test` | Membersihkan cache config dan menjalankan seluruh test Pest |
| `npm run dev` / `npm run build` | Compile CSS Tailwind (`resources/css/app.css`) & JS Alpine (`resources/js/app.js`) via Vite |
| `./vendor/bin/pint` | Formatting kode PHP sesuai standar Laravel Pint |

---

## 2. Pengujian Otomatis (`tests/`)

Test suite menggunakan **Pest PHP** (`tests/Pest.php`) dengan database SQLite `:memory:` (`phpunit.xml`).

```bash
php artisan test --compact
```

### Daftar Test Suite (`tests/Feature/`)

| Berkas | Cakupan Pengujian |
|---|---|
| `Auth/AuthenticationTest.php` | Render halaman login, autentikasi sukses/gagal, dan logout |
| `Auth/RegistrationTest.php` | Render halaman register dan registrasi warga baru |
| `Auth/PasswordUpdateTest.php` | Pembaruan password dan validasi `current_password` |
| `ProfileTest.php` | Tampil/ubah/hapus profil serta reset `email_verified_at` saat email berubah |
| `SpkDoneFeaturesTest.php` | Kuota dinamis di `SawService` & `/cek-nik`, validasi bobot total `100%` (tunggal & batch), highlight merah sel kosong & blokir SAW/cetak/ekspor, serta validasi arsip `.xlsx` 2 sheet (`Peringkat SAW` & `Dataset Warga`) |
| `SawBenchmarkTest.php` | Konsistensi matematika SAW murni ($V_i = \sum w_j \cdot r_{ij}$, urutan skor menurun, rank `1..n` terhadap fixture `tests/fixtures/laporan_benchmark.json`) serta render seluruh rute publik, admin, dan warga |
| `tests/Unit/SawServiceWhiteBoxTest.php` | Pengujian kotak putih (*white-box unit test* `WB-01`–`WB-05`) pada `SawService::calculate()`: master kosong, normalisasi `benefit`/`cost`, sel non-C2 kosong/`0` (*division-by-zero guard*), `C2 = 0`, dan batas kuota minimum |

Fixture `tests/fixtures/laporan_benchmark.json` menyimpan matriks normalisasi $r_{ij}$ untuk verifikasi lintas rumus pada pengujian otomatis.

---

## 3. Struktur Direktori Utama

| Direktori / File | Fungsi |
|---|---|
| `app/Http/Controllers/` | Controller publik, autentikasi, dasbor, CRUD master, penilaian, perhitungan SAW, settings, dan tim |
| `app/Http/Middleware/` | `RoleMiddleware` untuk pembatasan akses `admin` / `warga` |
| `app/Models/` | Model Eloquent (`User`, `Kriteria`, `Warga`, `Penilaian`, `Setting`, `TeamMember`) |
| `app/Services/SawService.php` | Mesin perhitungan SAW murni |
| `database/migrations/` & `database/seeders/` | Skema tabel dan data awal 25 warga RT 011/04 |
| `resources/views/` | Blade templates (`landing/`, `dashboard/warga/`, `dokumentasi/tabs/`, `perhitungan/`, `layouts/`) |
| `routes/web.php` & `routes/auth.php` | Definisi rute aplikasi dan autentikasi |
| `docker/` & `deploy` | Konfigurasi container Nginx/PHP-FPM dan skrip deploy VPS |
| `docs/` | Dokumentasi teknis dan panduan penggunaan |

---

## 4. Konvensi Kode

- **View modular:** Hindari file Blade monolitik; pecah bagian besar ke sub-direktori (`resources/views/landing/`, `resources/views/dashboard/warga/`, `resources/views/dokumentasi/tabs/`).
- **Alpine.js lokal:** Alpine dibundel lewat Vite (`resources/js/app.js`), jangan memuat CDN Alpine kedua. Gunakan `x-cloak` (bukan `style="display: none;"`) untuk menyembunyikan modal sebelum hidrasi.
- **Penamaan domain warga:** Selalu gunakan model `Warga` (tabel `warga`) dan kolom `team_members.nomor_induk`.
- **Aset hasil build & unggahan dinamis:** Aset hasil build (`public/build`) dan gambar unggahan admin (`public/uploads/settings/*` selain aset default yang dilacak Git) dibuat saat build/runtime.
