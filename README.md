# Sistem Informasi Absensi Karyawan — Kopi Cara Kita (Carakita)

Aplikasi presensi karyawan kedai kopi berbasis **Laravel 12** (**Kopi CaraKita, Condongcatur, Sleman, Yogyakarta**) dengan dukungan **Versi Mobile-First** dan **Versi Web Desktop + Grafik Chart.js** untuk multi-role (**Staff/Barista**, **Owner**, dan **Finance**), kamera presensi Face Recognition, serta validasi lokasi **Geofencing (Formula Haversine)**.

---

## Fitur Utama

### 1. Versi Web Desktop + Grafik (`Chart.js`)
- **Login Web Portal (`/web/login`)**: Halaman login desktop khusus **Owner** dan **Finance**.
- **Dashboard Owner Web (`/web/owner/dashboard`)**:
  - Ringkasan KPI harian, **Bar Chart Tren Kehadiran 7 Hari Terakhir**, dan **Doughnut Chart Komposisi Status Hari Ini**.
  - Log presensi real-time, approval izin pending, dan **editor pengaturan Geofencing & Jam Kerja**.
- **Laporan & Analitik Divisi (`/web/owner/report`)**: **Bar Chart** perbandingan kehadiran tim **Kitchen vs Bar** (Part-time & Full-time).
- **Manajemen Karyawan (`/web/owner/employees`)**: Tambah karyawan, cari data, aktif/nonaktifkan, dan hapus akun staf.
- **Riwayat Absensi (`/web/owner/attendance-history`)** & **Approval Izin (`/web/owner/leave-approvals`)**.
- **Jadwal Shift PDF (`/web/owner/schedule`)** & **Catatan Operasional (`/web/owner/notes`)**: Upload file jadwal shift PDF yang bisa diunduh staf serta papan catatan operasional kedai.
- **Dashboard Finance Web (`/web/finance/dashboard`)**:
  - **Stacked Bar Chart** rekap tepat waktu vs terlambat per karyawan dan **Doughnut Chart** kepatuhan target penggajian.
  - Filter periode bulan/tahun, cetak laporan, dan ekspor **Excel / CSV** (`/finance/export`).

### 2. Versi Mobile-First & Master Showcase
- **Onboarding & Multi-Role**: Splash screen (`/`), pemilihan peran (`/select-role`), login (`/login`), dan registrasi (`/register`).
- **Staff / Barista (`/dashboard`)**:
  - Status kehadiran harian (`Aktif` / `TIDAK AKTIF`), progres masuk bulanan, kalender riwayat kehadiran, unduh jadwal shift PDF, form pengajuan izin/sakit/cuti, catatan shift (`/staff/notes`), dan profil karyawan.
  - Halaman scan kamera presensi (`/attendance/scan`), konfirmasi sukses (`/attendance/success`), dan detail peta lokasi kedai (`/attendance/location`).
- **Owner Mobile (`/owner/dashboard`)**: Laporan (`/owner/report`), daftar kehadiran (`/owner/attendance-list`), jadwal PDF (`/owner/schedule`), catatan (`/owner/notes`), riwayat absen harian (`/owner/attendance-history`), data karyawan (`/owner/employees`), approval izin (`/owner/leave-approvals`), dan asisten **CK AI**.
- **Finance Mobile (`/finance/dashboard`)** & **Terminal (`/finance/terminal`)**.
- **Master Showcase (`/canvas`)**: Tampilan seluruh alur mockup UI dalam satu halaman presentasi.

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
   Seeder otomatis mengisi lokasi kedai, akun Owner/Finance, **12 akun karyawan**, riwayat presensi 14+ hari untuk grafik, contoh pengajuan izin, serta catatan operasional awal:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Buka di browser:
   - **Versi Web Desktop (Owner & Grafik):** `http://127.0.0.1:8000/web/owner/dashboard`
   - **Versi Web Desktop (Finance & Grafik):** `http://127.0.0.1:8000/web/finance/dashboard`
   - **Login Web Desktop:** `http://127.0.0.1:8000/web/login`
   - **Versi Mobile / Onboarding:** `http://127.0.0.1:8000`

---

## Akun Demo Login

Semua akun hasil seeder menggunakan kata sandi: **`password123`**

| Peran | Email | Halaman Tujuan |
|---|---|---|
| **Staff / Barista** | `staff@carakita.com` / `divacahya@gmail.com` | `/dashboard` |
| **Owner (Mobile / Web)** | `owner@carakita.com` / `fransiskus_herdyan@gmail.com` | `/owner/dashboard` atau `/web/owner/dashboard` |
| **Finance (Mobile / Web)** | `finance@carakita.com` | `/finance/dashboard` atau `/web/finance/dashboard` |

> **Catatan:** Untuk melihat seluruh mockup layar mobile secara bersamaan tanpa login, buka `http://127.0.0.1:8000/canvas`.
