# Troubleshooting

Gejala → penyebab → solusi. Periksa tabel di bawah sebelum mengubah kode.

## Contents

- [1. Triage Cepat](#1-triage-cepat)
- [2. Perhitungan SAW, Bobot & Penilaian](#2-perhitungan-saw-bobot--penilaian)
- [3. Akun Warga, Login & Klaim NIK](#3-akun-warga-login--klaim-nik)
- [4. Aset Vite, Upload & Deployment](#4-aset-vite-upload--deployment)
- [5. Docker & SQLite](#5-docker--sqlite)

---

## 1. Triage Cepat

```bash
php artisan about                                    # status environment, cache & driver
php artisan migrate:status                           # status seluruh migrasi database
php artisan test --compact                           # jalankan test suite
curl -i http://127.0.0.1:8000/up                     # health check lokal (atau :8080 di Docker)
tail -n 50 storage/logs/laravel.log                  # lihat error terbaru
```

---

## 2. Perhitungan SAW, Bobot & Penilaian

| Gejala | Penyebab | Solusi |
|---|---|---|
| Banner **"Perhitungan SAW Diblokir"**, cetak & ekspor Excel gagal | Masih ada warga dengan nilai kriteria kosong / `<= 0` (selain `C2`) | Buka `/admin/penilaian`, isi semua kolom bertanda merah (`border-rose-500`), lalu simpan |
| Gagal simpan pembobotan di `/admin/kriteria` (`total bobot seluruh kriteria wajib tepat 100%`) | Jumlah bobot seluruh kriteria bukan `1.00` (toleransi `0.001`) | Atur bobot tiap kriteria agar jumlahnya tepat `1.00` lalu klik Simpan Pembobotan |
| Tambah kriteria baru ditolak (`Total bobot ... tidak boleh melebihi 1.00`) | Akumulasi bobot kriteria lama + baru > `1.00` | Kurangi bobot kriteria yang ada terlebih dahulu, atau ubah bobot secara batch |
| Daftar penerima utama/cadangan tidak sesuai harapan | Nilai `kuota_utama` / `kuota_cadangan` di `/admin/settings` berubah, atau cache `Setting` belum segar | Periksa `/admin/settings`; simpan ulang atau jalankan `php artisan cache:clear` |

---

## 3. Akun Warga, Login & Klaim NIK

| Gejala | Penyebab | Solusi |
|---|---|---|
| `/cek-nik?nik=...` mengembalikan `422` (`Masukkan 16 digit NIK.`) | Input kurang/lebih dari 16 angka atau memakai nama/karakter huruf | Masukkan tepat 16 digit NIK angka (endpoint memang menolak pencarian nama/parsial) |
| `/cek-nik` mengembalikan `429 Too Many Requests` | Melebihi batas `20` permintaan/menit (Laravel) atau `15r/m` (Nginx) | Tunggu 1 menit sebelum mencoba ulang |
| Klaim NIK gagal (`NIK ini sudah terhubung dengan akun pengguna lain`) | Baris `warga` untuk NIK tersebut sudah terisi `user_id` akun lain | Admin RT memeriksa/memperbaiki tautan user di `/admin/data-warga/{id}/edit` |
| Warga tidak bisa mengubah nilai `C1`–`C4` di dasbor (`Data keluarga Anda sudah lengkap dan terkunci`) | Penguncian otomatis aktif setelah semua kriteria bernilai `> 0` | Minta Admin RT mengubah nilai melalui `/admin/penilaian` |
| Error `403 Anda tidak memiliki hak akses ke halaman ini` | Akun dengan role `warga` mengakses rute `/admin/*` | Login dengan akun `admin` (`admin@gmail.com` pada data seeder) |

---

## 4. Aset Vite, Upload & Deployment

| Gejala | Penyebab | Solusi |
|---|---|---|
| `Vite manifest not found at: public/build/manifest.json` | Aset frontend belum dibangun (karena `public/build` diabaikan Git) | Jalankan `npm ci && npm run build` (atau `./deploy` di server) |
| Tampilan modal berkedip saat halaman dimuat | CSS `x-cloak` belum terkompilasi atau aset lama di-cache browser | Jalankan `npm run build` dan `php artisan view:clear` |
| Upload logo/stempel gagal atau gambar pecah | Folder `public/uploads/settings` tidak ada / tidak writable, atau file > `2 MB` | Pastikan izin tulis folder `public/uploads` dan ukuran file `<= 2048 KB` |
| Perubahan rute/env tidak terbaca setelah pull | Cache Laravel (`config:cache` / `route:cache` / `view:cache`) masih lama | Jalankan `php artisan optimize:clear` |

---

## 5. Docker & SQLite

| Gejala | Penyebab | Solusi |
|---|---|---|
| `attempt to write a readonly database` di Docker | Izin file `/data/database.sqlite` bukan milik `www-data` | `docker compose exec app chown -R www-data:www-data /data storage bootstrap/cache` |
| Data warga/admin kosong saat container pertama kali menyala | Tabel `users` tidak kosong sebelum seed atau container belum selesai boot | Cek `docker compose logs app`; untuk seed manual: `docker compose exec app php artisan db:seed --force` |
| `composer docker:fresh` menghapus semua data | `docker compose down -v` menghapus named volume `sqlite`, `uploads`, `storage` | Gunakan `docker compose up -d --build` tanpa `-v` untuk update biasa |
| Port `8080` bentrok saat `docker compose up` | Aplikasi lain sudah memakai port `8080` di host | Ubah mapping `ports` service `web` di `docker-compose.yml` (mis. `"8081:80"`) |
