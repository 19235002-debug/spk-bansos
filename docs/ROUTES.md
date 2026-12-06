# Rute, Kontrak Endpoint & Validasi Modul

Katalog lengkap rute HTTP (`routes/web.php`, `routes/auth.php`), kontrak JSON `/cek-nik`, dan aturan validasi tiap controller.

## Contents

- [1. Rute Publik & Endpoint JSON `/cek-nik`](#1-rute-publik--endpoint-json-cek-nik)
- [2. Rute Autentikasi (`routes/auth.php`)](#2-rute-autentikasi-routesauthphp)
- [3. Rute Terautentikasi (`auth`) — Warga & Admin](#3-rute-terautentikasi-auth--warga--admin)
- [4. Rute Khusus Admin (`auth`, `role:admin`, `/admin/*`)](#4-rute-khusus-admin-auth-roleadmin-admin)
- [5. Ringkasan Aturan Validasi & Perilaku Khusus per Modul](#5-ringkasan-aturan-validasi--perilaku-khusus-per-modul)

---

## 1. Rute Publik & Endpoint JSON `/cek-nik`

| Method | URI | Nama | Middleware | Handler |
|---|---|---|---|---|
| `GET` | `/` | `landing` | — | `PublicController@landing` |
| `GET` | `/cek-nik` | `cek.nik` | `throttle:20,1` | `PublicController@cekNik` |
| `GET` | `/up` | — | — | Health check Laravel (`bootstrap/app.php`) |

### Kontrak `GET /cek-nik?nik=<16_digit>`

Input dibersihkan dari karakter non-digit; wajib **tepat 16 digit**.

- **Validasi gagal (`422`):**
  ```json
  { "status": "error", "message": "Masukkan 16 digit NIK." }
  ```
- **NIK tidak terdaftar (`200`):**
  ```json
  { "status": "not_found", "message": "NIK tidak ditemukan dalam daftar calon penerima bansos." }
  ```
- **Terdaftar, nilai belum lengkap (`200`):** `status: "pending"`, `data.status_type: "pending"`, `data.nik_masked: "317301******0001"`.
- **Sudah masuk pemeringkatan (`200`):**
  ```json
  {
    "status": "success",
    "data": {
      "kode": "A01",
      "nama": "Suparno",
      "nik_masked": "317301******0001",
      "rt_rw": "RT 011/04",
      "pekerjaan": "Buruh Harian",
      "rank": 1,
      "total_peserta": 25,
      "score": "0.858889",
      "status_type": "lulus",
      "status_title": "LOLOS KUOTA UTAMA (Penerima 1)",
      "status_desc": "Selamat! Data Anda memenuhi kriteria dan masuk dalam kuota utama penerima bansos."
    }
  }
  ```
  Nilai `data.status_type`: `"lulus"`, `"cadangan"`, atau `"tidak_lulus"`.

---

## 2. Rute Autentikasi (`routes/auth.php`)

| Method | URI | Nama | Middleware | Handler |
|---|---|---|---|---|
| `GET` / `POST` | `/register` | `register` | `guest` | `RegisteredUserController@create` / `store` |
| `GET` / `POST` | `/login` | `login` | `guest` | `AuthenticatedSessionController@create` / `store` |
| `PUT` | `/password` | `password.update` | `auth` | `PasswordController@update` |
| `POST` | `/logout` | `logout` | `auth` | `AuthenticatedSessionController@destroy` |

---

## 3. Rute Terautentikasi (`auth`) — Warga & Admin

| Method | URI | Nama | Handler | Keterangan |
|---|---|---|---|---|
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index` | Render `dashboard.admin` atau `dashboard.warga` sesuai `role` |
| `GET` | `/hasil-bansos` | `hasil.index` | `PerhitunganController@index` | Ringkasan hasil perhitungan SAW |
| `GET` | `/team` | `team.index` | `TeamController@index` | Daftar tim pengembang & ringkasan peran |
| `GET` | `/dokumentasi` | `dokumentasi.index` | `DokumentasiController@index` | Dokumentasi internal dalam aplikasi |
| `POST` | `/warga/claim-nik` | `warga.claimNik` | `DashboardController@claimNim` | Tautkan akun login warga dengan NIK & isi skor awal |
| `POST` | `/warga/pengajuan` | `warga.updatePengajuan` | `DashboardController@updatePengajuan` | Simpan biodata & nilai `C1`–`C4` (terkunci bila sudah lengkap) |
| `GET` | `/warga/cetak-bukti` | `warga.cetakWarga` | `PerhitunganController@cetakWarga` | Halaman cetak kartu bukti warga login |
| `GET` | `/warga/cetak-transkrip` | `warga.cetakTranskrip` | `PerhitunganController@cetakWarga` | Alias cetak transkrip seleksi warga login |
| `GET` / `PATCH` / `DELETE` | `/profile` | `profile.edit` / `update` / `destroy` | `ProfileController` | Kelola profil dan hapus akun |

---

## 4. Rute Khusus Admin (`auth`, `role:admin`, `/admin/*`)

| Method | URI | Nama | Handler |
|---|---|---|---|
| `GET` / `POST` / `PUT` / `DELETE` | `/admin/kriteria` (`create`, `{kriteria}`, `edit`) | `kriteria.*` | `KriteriaController` |
| `POST` | `/admin/kriteria/bobot` | `kriteria.updateBobot` | `KriteriaController@updateBobot` |
| `GET` / `POST` / `PUT` / `DELETE` | `/admin/data-warga` (`create`, `{warga}`, `edit`) | `warga.*` | `WargaController` |
| `GET` | `/admin/penilaian` | `penilaian.index` | `PenilaianController@index` |
| `POST` | `/admin/penilaian/batch` | `penilaian.updateBatch` | `PenilaianController@updateBatch` |
| `GET` | `/admin/perhitungan` | `perhitungan.index` | `PerhitunganController@index` |
| `GET` | `/admin/perhitungan/cetak` | `perhitungan.cetak` | `PerhitunganController@cetak` |
| `GET` | `/admin/perhitungan/export-excel` | `perhitungan.exportExcel` | `PerhitunganController@exportExcel` |
| `GET` | `/admin/settings` | `settings.index` | `SettingController@index` |
| `POST` | `/admin/settings` | `settings.update` | `SettingController@update` |
| `POST` | `/admin/settings/reset` | `settings.reset` | `SettingController@reset` |
| `POST` / `PUT` / `DELETE` | `/admin/team`, `/admin/team/{team}` | `team.store` / `update` / `destroy` | `TeamController` |
| `POST` | `/admin/reset-sample-data` | `admin.resetSampleData` | `DashboardController@resetSampleData` |

---

## 5. Ringkasan Aturan Validasi & Perilaku Khusus per Modul

| Modul | Aturan Validasi & Perilaku Penting |
|---|---|
| `RegisteredUserController` | `name`, `email` unik, `nik` opsional (`max:30`), `password` `confirmed`. *Smart NIK linking*: bila `nik` belum punya `user_id`, akun ditautkan ke baris `warga` tersebut; bila sudah punya `user_id`, ditolak; bila baru, record `warga` dibuat (`rt_rw = 'RT 011/04'`) + skor `0` untuk tiap kriteria. |
| `DashboardController` | `claimNim()`: `nik` `required\|min:6\|max:30` (dibersihkan ke digit), menolak NIK milik user lain. `updatePengajuan()`: menolak jika user bukan `admin` dan seluruh kriteria sudah bernilai `> 0`; `rt_rw` & `pekerjaan` wajib, `nilai.*` `required\|numeric\|min:0`. `resetSampleData()`: memanggil `Artisan::call('db:seed', ['--force' => true])`. |
| `KriteriaController` | `kode_kriteria` unik (`max:10`, otomatis huruf kapital), `bobot` `0.01..1.0`, `tipe` `in:benefit,cost`. `store()` & `update()` menolak total bobot `> 1.0001`. `updateBobot()` memakai `DB::transaction` dan menolak jika total bobot != `1.00` (toleransi `0.001`). |
| `WargaController` | Daftar 5 baris/halaman urut `nik`. `nik` `required\|unique:warga,nik`, `no_kk` `nullable\|unique:warga,no_kk`. Mendukung `create_user=1` (otomatis buat user `role=warga`, password default `password123` saat create atau input `password` min 6 karakter saat edit). Membuat baris `penilaian` awal `0` untuk semua kriteria. |
| `PenilaianController` | Matriks 5 warga/halaman + ringkasan global `incompleteSummary`. `updateBatch()` menghapus titik pemisah ribuan pada `C1` (mis. `1.200.000` → `1200000`), mengganti koma menjadi titik untuk kriteria lain, mewajibkan `min:0` untuk `C2` dan `gt:0` untuk kriteria lainnya. |
| `PerhitunganController` | `cetak()` & `exportExcel()` dialihkan dengan flash error bila `$sawData['isComplete']` bernilai `false`. `exportExcel()` membangun arsip `.xlsx` native (`ZipArchive`) berisi 2 sheet: `Peringkat SAW` dan `Dataset Warga`. `cetakWarga()` menggunakan `firstOrFail()` berdasarkan `user_id` pengguna login. |
| `SettingController` | Validasi kuota (`kuota_utama` `1..500`, `kuota_cadangan` `0..500`) serta unggahan gambar (`favicon`, `app_logo`, `stempel_rt`, maks. `2048 KB`) ke `public/uploads/settings/` dan menghapus berkas lama otomatis. |
| `TeamController` | `nama`, `nomor_induk`, `peran` wajib; `email`, `tugas`, `github_url`, `linkedin_url`, `urutan` opsional. |
