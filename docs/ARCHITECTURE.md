# Arsitektur Sistem & Invarian

Rancangan arsitektur, batas keamanan, dan aturan inti **SPK Bansos RT 011/04**.

## Contents

- [1. Topologi Sistem](#1-topologi-sistem)
- [2. Peta Komponen (`app/` & `resources/`)](#2-peta-komponen-app--resources)
- [3. Siklus Hidup Perhitungan SAW (`SawService::calculate()`)](#3-siklus-hidup-perhitungan-saw-sawservicecalculate)
- [4. Invarian & Batas Sistem](#4-invarian--batas-sistem)

---

## 1. Topologi Sistem

Aplikasi berjalan sebagai monolit Laravel 12 (SSR Blade + endpoint JSON `/cek-nik`). Pada mode Docker, Nginx bertugas sebagai reverse proxy sekaligus pembatas akses berkas statis di depan PHP-FPM dan SQLite.

```mermaid
flowchart TD
    U["Pengguna — Warga (Publik / Login) & Pengurus RT (Admin)"]

    subgraph WEB["Web Layer (Nginx / Apache / php artisan serve)"]
        PX["Security Headers · Rate Limit (/cek-nik, /login, /register) · Static Assets (public/build, public/uploads)"]
    end

    subgraph APP["Laravel 12 Application"]
        RT["Routing (routes/web.php, routes/auth.php)<br/>Health: /up · Middleware: guest, auth, role:admin, throttle:20,1"]
        CT["Controllers (app/Http/Controllers/*)<br/>PublicController · DashboardController · KriteriaController<br/>WargaController · PenilaianController · PerhitunganController<br/>SettingController · TeamController · DokumentasiController"]
        SV["SawService (app/Services/SawService.php)<br/>Matriks X → Min/Max → Normalisasi R → Skor Vi → Ranking & Kuota"]
        MD["Eloquent Models & Helpers<br/>User · Kriteria · Warga · Penilaian · Setting (Cache 3600s) · TeamMember"]
        RT --> CT --> SV --> MD
    end

    DB[("Database<br/>SQLite WAL / MySQL")]
    U -->|"HTTP / HTTPS"| PX --> RT
    MD --> DB
```

---

## 2. Peta Komponen (`app/` & `resources/`)

| Path | Tanggung Jawab |
|---|---|
| `bootstrap/app.php` | Konfigurasi routing (`web.php`, `console.php`, `/up`) dan registrasi alias middleware `role` |
| `app/Providers/AppServiceProvider.php` | Memuat `app/helpers.php` saat boot aplikasi |
| `app/helpers.php` | Menyediakan fungsi global `setting($key, $default)` (juga terdaftar di `composer.json` autoload `files`) |
| `app/Http/Middleware/RoleMiddleware.php` | Validasi `user()->role` terhadap parameter peran (`admin` / `warga`), mengembalikan `403` jika tidak berhak |
| `app/Http/Controllers/PublicController.php` | Landing page (`/`) dan API publik cek status 16 digit NIK (`/cek-nik`) |
| `app/Http/Controllers/Auth/*` | Login, logout, update password, dan registrasi dengan *Smart NIK linking* |
| `app/Http/Controllers/DashboardController.php` | Dasbor admin/warga, klaim NIK (`claimNim`), pengajuan mandiri warga (`updatePengajuan`), reset data contoh |
| `app/Http/Controllers/KriteriaController.php` | CRUD kriteria dan pembaruan bobot batch dengan validasi total tepat `1.00` |
| `app/Http/Controllers/WargaController.php` | CRUD data warga (`warga`), opsi pembuatan akun login otomatis, inisialisasi skor awal `0` |
| `app/Http/Controllers/PenilaianController.php` | Matriks input nilai batch per halaman, pembersihan format Rupiah/koma, deteksi sel kosong |
| `app/Http/Controllers/PerhitunganController.php` | Tampilan hasil SAW, cetak Berita Acara A4, cetak kartu bukti warga, ekspor OOXML `.xlsx` native (`ZipArchive`) |
| `app/Http/Controllers/SettingController.php` | Pengaturan branding RT, kuota utama/cadangan, upload `favicon`/`app_logo`/`stempel_rt`, reset default |
| `app/Http/Controllers/TeamController.php` | Tampilan daftar tim pengembang dan CRUD khusus admin |
| `app/Http/Controllers/DokumentasiController.php` | Halaman dokumentasi metode SAW dan panduan internal di dalam aplikasi |
| `app/Http/Controllers/ProfileController.php` | Edit nama/email profil dan hapus akun dengan validasi password |
| `app/Services/SawService.php` | Mesin perhitungan SAW murni tanpa override/hardcode angka |
| `app/Models/*` | Model Eloquent; `Warga` memetakan tabel `warga`, `Setting` membungkus cache 1 jam |
| `resources/views/` | Blade views terstruktur: `landing/*`, `dashboard/warga/*`, `dokumentasi/tabs/*`, `perhitungan/*`, `layouts/*` |

Arah ketergantungan: `routes → controllers → SawService / Models → database`. Seluruh tampilan berada di `resources/views/`.

---

## 3. Siklus Hidup Perhitungan SAW (`SawService::calculate()`)

1. **Muat data dasar** — Ambil `Kriteria` terurut `kode_kriteria` (`C1`..`Cn`) dan `Warga::with('penilaian')` terurut `nik`, lalu beri kode urut `A01`, `A02`, dst.
2. **Muat kuota dinamis** — Baca `Setting::get('kuota_utama', 10)` (minimal `1`) dan `Setting::get('kuota_cadangan', 5)` (minimal `0`).
3. **Susun Matriks Keputusan ($X$) & cek kelengkapan** — Indeks penilaian dengan `keyBy('kriteria_id')` agar bebas query N+1. Sel dianggap kosong (`isMissing`) apabila tidak ada baris penilaian, `nilai === null`, atau `nilai <= 0` — **kecuali** `C2` (jumlah tanggungan) yang mengizinkan nilai `0`.
4. **Tentukan pembagi Min/Max (`minMax`)**:
   - Atribut `benefit`: $\max_i x_{ij}$ (fallback `1` bila `<= 0`).
   - Atribut `cost`: $\min_i x_{ij}$ dari seluruh nilai `> 0` (fallback `1` bila tidak ada).
5. **Hitung Matriks Normalisasi ($R$)** dengan pembulatan 6 angka di belakang koma (`round(..., 6)`):
   - `benefit`: $r_{ij} = \frac{x_{ij}}{\max_i x_{ij}}$
   - `cost`: $r_{ij} = \frac{\min_i x_{ij}}{x_{ij}}$
6. **Hitung Skor Preferensi ($V_i$) & Ranking**:
   - $V_i = \sum_{j=1}^{n} (w_j \cdot r_{ij})$, dibulatkan 6 desimal.
   - Urutkan menurun berdasarkan `score` (`usort`), tetapkan `rank` `1..n` dan `status_kelayakan`:
     - `rank <= kuotaUtama` → `LOLOS KUOTA UTAMA (Penerima {rank})`
     - `rank <= kuotaUtama + kuotaCadangan` → `CADANGAN (Prioritas {rank - kuotaUtama})`
     - selebihnya → `Belum Masuk Kuota Bansos`

---

## 4. Invarian & Batas Sistem

1. **Perhitungan SAW 100% murni.** `SawService` menghitung langsung dari data `kriteria`, `warga`, dan `penilaian` di database tanpa tabel lookup/benchmark statis.
2. **Gerbang kelengkapan data.** Cetak Berita Acara (`/admin/perhitungan/cetak`) dan ekspor Excel (`/admin/perhitungan/export-excel`) ditolak apabila `$sawData['isComplete'] === false` (masih ada sel nilai warga yang kosong).
3. **Pembatasan bobot kriteria.** Penambahan/perubahan kriteria tunggal menolak total bobot `> 1.0001`, dan penyimpanan bobot massal menolak total selain `1.00` (toleransi `0.001`).
4. **Kunci pengajuan mandiri warga.** Akun warga non-admin yang sudah mengisi seluruh nilai kriteria `> 0` tidak dapat mengubah data pengajuannya lagi; koreksi selanjutnya hanya melalui Pengurus RT (Admin).
5. **Tanpa package PDF/Excel eksternal.** Cetak Berita Acara & Kartu Bukti memanfaatkan layout CSS siap cetak A4 di browser, sementara ekspor `.xlsx` dihasilkan native via `ZipArchive`.
