# Model Keamanan

Mekanisme perlindungan data warga, kontrol akses peran, batas endpoint publik, dan hardening HTTP pada **SPK Bansos RT 011/04**.

## Contents

- [1. Autentikasi & Sesi](#1-autentikasi--sesi)
- [2. Kontrol Akses Berbasis Peran (`RoleMiddleware`)](#2-kontrol-akses-berbasis-peran-rolemiddleware)
- [3. Proteksi Endpoint Publik `/cek-nik`](#3-proteksi-endpoint-publik-cek-nik)
- [4. Integritas Data Warga & Pembobotan](#4-integritas-data-warga--pembobotan)
- [5. Keamanan Unggahan & HTTP Hardening (`docker/nginx.conf`)](#5-keamanan-unggahan--http-hardening-dockernginxconf)
- [6. Keterbatasan yang Diketahui & Checklist Produksi](#6-keterbatasan-yang-diketahui--checklist-produksi)

---

## 1. Autentikasi & Sesi

- Memakai guard sesi standar Laravel (`web`, bcrypt dengan `BCRYPT_ROUNDS=12`, proteksi CSRF bawaan Laravel pada seluruh form mutasi).
- Alur yang tidak dipakai (email verification, forgot/reset password tanpa SMTP, dan confirm password) dinonaktifkan dari `routes/auth.php` untuk memperkecil permukaan serangan.
- Pembuatan akun baru (`POST /register`) selalu memaksa `role = 'warga'`; tidak ada input role dari formulir publik.

---

## 2. Kontrol Akses Berbasis Peran (`RoleMiddleware`)

| Peran | Akses |
|---|---|
| Publik (`guest`) | `/`, `/cek-nik`, `/login`, `/register`, `/up` |
| `warga` (`auth`) | `/dashboard` (tampilan warga), `/hasil-bansos`, `/team`, `/dokumentasi`, `/warga/claim-nik`, `/warga/pengajuan`, `/warga/cetak-bukti`, `/warga/cetak-transkrip`, `/profile` |
| `admin` (`auth`, `role:admin`) | Seluruh fitur warga + `/admin/kriteria*`, `/admin/data-warga*`, `/admin/penilaian*`, `/admin/perhitungan*`, `/admin/settings*`, `/admin/team*`, `/admin/reset-sample-data` |

`RoleMiddleware` menolak pengguna yang belum login dengan redirect ke `/login`, dan mengembalikan HTTP `403` untuk pengguna yang tidak memiliki peran yang dipersyaratkan.

---

## 3. Proteksi Endpoint Publik `/cek-nik`

- **Pencegahan enumerasi nama / NIK parsial:** `PublicController::cekNik` hanya melayani pencarian **16 digit NIK persis**. Query pendek, huruf, atau nama warga ditolak dengan HTTP `422`.
- **Masking NIK:** respons JSON menyamarkan 6 digit tengah (`317301******0001`) sehingga NIK lengkap tidak dikembalikan ulang ke klien.
- **Rate limiting berlapis:**
  - Level aplikasi Laravel: `throttle:20,1` (maks. 20 permintaan per menit per IP).
  - Level Nginx (`docker/nginx.conf`): zona `auth` `15r/m` (`burst=10`, HTTP `429`).

---

## 4. Integritas Data Warga & Pembobotan

- **Klaim NIK aman:** `RegisteredUserController` dan `DashboardController::claimNim()` menolak mengaitkan NIK yang sudah terhubung dengan `user_id` pengguna lain.
- **Kunci otomatis pengajuan warga:** Setelah seluruh kriteria bernilai `> 0`, akun warga tidak dapat menimpa nilainya sendiri lewat `/warga/pengajuan`; revisi harus melalui Admin RT agar hasil verifikasi lapangan tidak dimanipulasi.
- **Blokir laporan saat data belum lengkap:** `PerhitunganController::cetak()` dan `exportExcel()` menolak ekspor apabila ada sel nilai warga yang kosong.
- **Kunci transaksi pembobotan:** `KriteriaController::updateBobot()` mengecek total bobot wajib `1.00` sebelum menulis dalam `DB::transaction`.

---

## 5. Keamanan Unggahan & HTTP Hardening (`docker/nginx.conf`)

- **Unggahan gambar (`SettingController`):** hanya menerima ekstensi gambar (`ico,png,jpg,jpeg,svg` untuk favicon; `png,jpg,jpeg,svg` untuk logo & stempel) maksimal `2048 KB`, disimpan ke `public/uploads/settings/`.
- **Blokir eksekusi di Nginx (`docker/nginx.conf`):**
  - Hanya `/index.php` yang diteruskan ke PHP-FPM (`location ~ \.php$ { return 404; }`).
  - Memblokir akses ke file tersembunyi (`.env`, `.git`), ekstensi sensitif (`.sqlite`, `.sql`, `.log`, `.sh`, `.ini`), serta eksekusi `.php`/`.html` di dalam `/uploads/` dan `/storage/`.
  - Header aktif: `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, dan `Content-Security-Policy`.

---

## 6. Keterbatasan yang Diketahui & Checklist Produksi

- **Reset password warga:** karena alur SMTP forgot-password dinonaktifkan, admin mereset password akun warga melalui menu edit warga (`/admin/data-warga/{id}/edit`).
- **Checklist sebelum go-live:**
  1. Set `APP_ENV=production` dan `APP_DEBUG=false` di `.env` / `.env.docker`.
  2. Pastikan `APP_KEY` unik per environment.
  3. Ubah password seluruh akun hasil `UserSeeder` (`admin@gmail.com` dan akun warga contoh) atau hapus data contoh sebelum mengisi data warga asli.
  4. Jalankan aplikasi di balik HTTPS (reverse proxy host / Cloudflare / Nginx TLS).
