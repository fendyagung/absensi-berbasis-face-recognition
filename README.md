# Sistem Informasi Absensi Karyawan — Kopi Cara Kita (Carakita)

Aplikasi web mobile-first berbasis **Laravel 12** untuk manajemen presensi karyawan kedai kopi (**Kopi CaraKita, Condongcatur, Sleman, Yogyakarta**) dengan dukungan multi-role (**Staff/Barista**, **Owner**, dan **Finance**), kamera presensi Face Recognition, serta validasi lokasi **Geofencing (Formula Haversine)**.

---

## Fitur Utama

- **Onboarding & Multi-Role**: Splash screen (`/`), pemilihan peran (`/select-role`), login (`/login`), dan registrasi (`/register`).
- **Staff / Barista (`/dashboard`)**:
  - Status kehadiran harian (`Aktif` / `TIDAK AKTIF`), progres masuk bulanan, kalender riwayat kehadiran, dan profil karyawan.
  - Halaman scan kamera presensi (`/attendance/scan`), konfirmasi sukses (`/attendance/success`), dan detail peta lokasi kedai (`/attendance/location`).
- **Owner (`/owner/dashboard`)**:
  - Menu **Laporan** (`/owner/report`), **Daftar Kehadiran** (`/owner/attendance-list`), **Jadwal PDF** (`/owner/schedule`), **Riwayat Absen Harian** (`/owner/attendance-history`), **Data Karyawan** (`/owner/employees`), dan **Approval Izin** (`/owner/leave-approvals`).
  - Prototipe asisten **CK AI** pada tab Chat Bot untuk ringkasan presensi.
- **Finance (`/finance/dashboard`)**:
  - Rekap kehadiran (tepat waktu vs terlambat) per periode bulan/tahun dan ekspor laporan ke **Excel / CSV** (`/finance/export`).
- **Master Showcase (`/canvas`)**: Tampilan seluruh alur mockup UI Figma dalam satu halaman presentasi.

---

## Prasyarat

- **PHP >= 8.2** (misal melalui XAMPP)
- **Composer**
- **MySQL / MariaDB** (atau SQLite)
- **Git**

---

## Cara Menjalankan Proyek (Untuk Anggota Kelompok)

1. **Clone repositori**
   ```bash
   git clone https://github.com/fendyagung/absensi-berbasis-face-recognition.git
   cd absensi-berbasis-face-recognition
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Siapkan file `.env` dan App Key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell/CMD jika `cp` tidak dikenali, gunakan `copy .env.example .env`)*

4. **Konfigurasi Database di `.env`**
   - **Opsi A — Menggunakan MySQL (XAMPP):**
     1. Nyalakan **Apache** & **MySQL** di XAMPP Control Panel.
     2. Buat database baru bernama `absensi_kopi` di phpMyAdmin.
     3. Sesuaikan pengaturan di file `.env`:
        ```env
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=absensi_kopi
        DB_USERNAME=root
        DB_PASSWORD=
        SESSION_DRIVER=file
        ```
   - **Opsi B — Cepat tanpa MySQL (SQLite):**
     Buat file kosong `database/database.sqlite`, lalu pastikan di `.env`:
     ```env
     DB_CONNECTION=sqlite
     SESSION_DRIVER=file
     ```

5. **Jalankan Migrasi & Seeder**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser: **`http://127.0.0.1:8000`**

---

## Akun Demo Login

Semua akun hasil seeder menggunakan kata sandi: **`password123`**

| Peran | Email | Halaman Tujuan |
|---|---|---|
| **Staff / Barista** | `staff@carakita.com` / `divacahya@gmail.com` | `/dashboard` |
| **Owner** | `owner@carakita.com` / `fransiskus_herdyan@gmail.com` | `/owner/dashboard` |
| **Finance** | `finance@carakita.com` | `/finance/dashboard` |

> **Catatan:** Untuk melihat seluruh mockup layar secara bersamaan tanpa login, buka `http://127.0.0.1:8000/canvas`.
