# 🚀 Panduan Setup E-Leave System

## Prasyarat
- PHP >= 8.1
- Composer
- SQLite (sudah tersedia di PHP default) atau MySQL

## Langkah Instalasi

### 1. Copy file project ini ke server Anda

### 2. Install dependencies
```bash
composer install
```

### 3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai database Anda:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/full/path/to/database/database.sqlite
```
Atau MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eleave_db
DB_USERNAME=your_user
DB_PASSWORD=your_pass
```

### 4. Buat database & jalankan migrasi
```bash
touch database/database.sqlite   # untuk SQLite
php artisan migrate --seed
```

### 5. Setup storage
```bash
php artisan storage:link
```

### 6. Jalankan server
```bash
php artisan serve
```

Buka http://localhost:8000

---

## 🔑 Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin/HRD | admin@eleave.com | password |
| HRD Staff | hrd@eleave.com | password |
| Manager | manager@eleave.com | password |
| Karyawan | employee@eleave.com | password |

---

## 📋 Fitur Sistem

### Alur Persetujuan
1. **Karyawan** mengajukan cuti → status: `pending`
2. **Atasan Langsung** menyetujui → status: `approved_by_manager`
3. **HRD** menyetujui final → status: `approved`
4. Kuota cuti otomatis berkurang setelah approved

### Fitur Utama
- ✅ Dashboard dengan statistik real-time
- ✅ Kalender cuti interaktif (FullCalendar)
- ✅ Approval bertingkat (Atasan → HRD)
- ✅ Sisa kuota cuti otomatis terkurangi
- ✅ Cetak surat cuti (tampilan print-friendly)
- ✅ Notifikasi sistem in-app
- ✅ Manajemen karyawan oleh HRD/Admin
- ✅ Laporan per departemen
- ✅ Upload lampiran dokumen
- ✅ Kalender tim (siapa yang sedang cuti)

### Struktur Direktori Utama
```
app/
  Http/Controllers/
    AuthController.php          - Login/logout
    DashboardController.php     - Dashboard & kalender
    LeaveRequestController.php  - Pengajuan & approval
    NotificationController.php  - Notifikasi
    AdminController.php         - User, leave types, laporan
  Models/
    User.php, LeaveRequest.php, LeaveType.php
    LeaveBalance.php, LeaveNotification.php

database/migrations/            - 5 migration files
database/seeders/               - Data demo

resources/views/
  layouts/app.blade.php         - Layout utama
  auth/login.blade.php          - Halaman login
  dashboard.blade.php           - Dashboard
  calendar.blade.php            - Kalender cuti
  leave-requests/               - CRUD pengajuan
  admin/                        - Panel admin/HRD
  notifications/                - Notifikasi
```
