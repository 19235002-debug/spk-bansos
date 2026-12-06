# Database, Migrasi & Seeder

Skema basis data, riwayat migrasi, relasi antar tabel, seeder data contoh, serta prosedur backup dan restore untuk **SPK Bansos RT 011/04**.

## Contents

- [1. Backend & Konfigurasi SQLite](#1-backend--konfigurasi-sqlite)
- [2. Daftar Migrasi](#2-daftar-migrasi)
- [3. Tabel Aplikasi](#3-tabel-aplikasi)
  - [`users`](#users)
  - [`kriteria`](#kriteria)
  - [`warga`](#warga)
  - [`penilaian`](#penilaian)
  - [`settings`](#settings)
  - [`team_members`](#team_members)
- [4. Diagram Relasi](#4-diagram-relasi)
- [5. Seeder (`database/seeders/`)](#5-seeder-databaseseeders)
- [6. Backup & Restore](#6-backup--restore)

---

## 1. Backend & Konfigurasi SQLite

- **Default:** SQLite (`DB_CONNECTION=sqlite`) pada `database/database.sqlite` (lokal) atau `/data/database.sqlite` (Docker volume `sqlite`).
- **Pengujian:** Pest menggunakan SQLite `:memory:` (`phpunit.xml`).
- **Produksi Docker (`.env.docker.example`):** mengaktifkan `DB_BUSY_TIMEOUT=5000`, `DB_JOURNAL_MODE=WAL`, dan `DB_SYNCHRONOUS=NORMAL`.

---

## 2. Daftar Migrasi

| Berkas Migrasi | Perubahan |
|---|---|
| `0001_01_01_000000_create_users_table.php` | Tabel `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table.php` | Tabel `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | Tabel `jobs`, `job_batches`, `failed_jobs` |
| `2026_10_01_000001_create_kriteria_table.php` | Tabel `kriteria` |
| `2026_10_01_000002_create_alternatif_table.php` | Tabel `warga` (nama file historis `alternatif`, nama tabel SQL `warga`) |
| `2026_10_01_000003_create_penilaian_table.php` | Tabel `penilaian` + unique constraint `(warga_id, kriteria_id)` |
| `2026_10_02_000001_create_team_members_table.php` | Tabel `team_members` |
| `2026_10_02_000002_create_settings_table.php` | Tabel `settings` + insert 8 kunci awal |
| `2026_10_03_000000_update_users_role_column.php` | Penyesuaian kolom `role` pada `users` |
| `2026_10_03_000001_add_no_kk_to_alternatif_table.php` | Memastikan kolom `no_kk` ada pada `warga` |
| `2026_10_04_000000_rename_nim_to_nomor_induk_in_team_members.php` | Mengganti kolom `nim` menjadi `nomor_induk` pada `team_members` |

*(Aturan migrasi: jangan mengedit berkas migrasi lama yang sudah rilis; buat berkas migrasi baru untuk perubahan skema berikutnya.)*

---

## 3. Tabel Aplikasi

### `users`

| Kolom | Tipe & Constraint | Keterangan |
|---|---|---|
| `id` | PK auto-increment | |
| `name` | string | Nama lengkap |
| `email` | string, unique | Email login |
| `email_verified_at` | timestamp nullable | Kolom standar Laravel |
| `password` | string | Hash bcrypt |
| `role` | string | `'admin'` atau `'warga'` |
| `remember_token` | string nullable | Token remember-me |

### `kriteria`

| Kolom | Tipe & Constraint | Keterangan |
|---|---|---|
| `id` | PK auto-increment | |
| `kode_kriteria` | string, unique | Mis. `C1`, `C2`, `C3`, `C4` |
| `nama_kriteria` | string | Label kriteria |
| `bobot` | float / double | Bobot desimal (`0.01`–`1.00`) |
| `tipe` | string | `'benefit'` atau `'cost'` |

### `warga`

*(Model `App\Models\Warga`, `$table = 'warga'`.)*

| Kolom | Tipe & Constraint | Keterangan |
|---|---|---|
| `id` | PK auto-increment | |
| `user_id` | FK nullable → `users.id` (`onDelete('cascade')`) | Tautan akun login warga |
| `no_kk` | string nullable, unique | Nomor Kartu Keluarga |
| `nik` | string, unique | Nomor Induk Kependudukan (16 digit) |
| `nama_warga` | string | Nama Kepala Keluarga |
| `rt_rw` | string nullable | Wilayah (mis. `RT 011/04`) |
| `alamat` | string nullable | Alamat tempat tinggal |
| `pekerjaan` | string nullable | Pekerjaan utama |

### `penilaian`

| Kolom | Tipe & Constraint | Keterangan |
|---|---|---|
| `id` | PK auto-increment | |
| `warga_id` | FK → `warga.id` (`onDelete('cascade')`) | Referensi warga |
| `kriteria_id` | FK → `kriteria.id` (`onDelete('cascade')`) | Referensi kriteria |
| `nilai` | double | Nilai mentah kriteria (Rupiah, jiwa, skor 1–5, atau VA) |

Constraint unik komposit: `unique(['warga_id', 'kriteria_id'])`.

### `settings`

| Kolom | Tipe & Constraint | Keterangan |
|---|---|---|
| `id` | PK auto-increment | |
| `key` | string, unique | Nama kunci pengaturan (`kuota_utama`, `app_name`, dll.) |
| `value` | text nullable | Nilai pengaturan |

### `team_members`

| Kolom | Tipe & Constraint | Keterangan |
|---|---|---|
| `id` | PK auto-increment | |
| `nama` | string | Nama anggota tim |
| `nomor_induk` | string | Nomor induk / identitas anggota |
| `peran` | string | Peran dalam tim (`Project Manager`, `System Analyst`, `Developer`, `Tester`, dll.) |
| `email`, `tugas`, `avatar`, `github_url`, `linkedin_url` | string/text nullable | Detail profil |
| `urutan` | integer default `0` | Urutan tampil di `/team` |

---

## 4. Diagram Relasi

```mermaid
erDiagram
    USERS ||--o| WARGA : "user_id (nullable, cascade)"
    WARGA ||--o{ PENILAIAN : "warga_id (cascade)"
    KRITERIA ||--o{ PENILAIAN : "kriteria_id (cascade)"

    USERS {
        int id PK
        string email UK
        string role
    }
    WARGA {
        int id PK
        int user_id FK
        string nik UK
        string no_kk UK
        string nama_warga
    }
    KRITERIA {
        int id PK
        string kode_kriteria UK
        double bobot
        string tipe
    }
    PENILAIAN {
        int id PK
        int warga_id FK
        int kriteria_id FK
        double nilai
    }
```

---

## 5. Seeder (`database/seeders/`)

`DatabaseSeeder` menjalankan lima seeder secara idempoten (`firstOrCreate` / `updateOrCreate`):

| Seeder | Data yang Diisi |
|---|---|
| `UserSeeder` | 1 akun admin (`admin@gmail.com` / `password`) + 25 akun warga (`suparno@gmail.com`..`gunawan@gmail.com` / `password`) |
| `KriteriaSeeder` | 4 kriteria default (`C1` 0.35 cost, `C2` 0.25 benefit, `C3` 0.20 benefit, `C4` 0.20 cost) |
| `WargaSeeder` | 25 data KK warga RT 011/04 beserta nilai awal `penilaian` C1–C4 |
| `TeamMemberSeeder` | Daftar anggota tim pengembang proyek |
| `SettingSeeder` | Identitas RT 011/04 Jelambar, `stempel_1791339945.png`, `kuota_utama=10`, `kuota_cadangan=5` |

Jalankan ulang kapan saja tanpa duplikasi:

```bash
php artisan db:seed
```

---

## 6. Backup & Restore

### SQLite Lokal

```bash
# Backup aman (konsisten meski WAL aktif)
sqlite3 database/database.sqlite ".backup 'backup-spk-$(date +%F).sqlite'"

# Restore
cp backup-spk-YYYY-MM-DD.sqlite database/database.sqlite
```

### SQLite di Docker (`sqlite` volume)

```bash
# Backup dari container app
docker compose exec app sh -c 'cp /data/database.sqlite /tmp/backup.sqlite'
docker compose cp app:/tmp/backup.sqlite ./backup-spk-$(date +%F).sqlite

# Restore
docker compose cp ./backup-spk-YYYY-MM-DD.sqlite app:/data/database.sqlite
docker compose restart app
```
