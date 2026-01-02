# 📋 Task Tracker

Aplikasi manajemen tugas sederhana berbasis web dengan tampilan fleksibel (Kanban, List, Tabel). Dibangun menggunakan **CodeIgniter 4** dan **AdminLTE 3**.

![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-EF4223?style=flat-square&logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## ✨ Fitur

| Fitur | Deskripsi |
|-------|-----------|
| 📌 Manajemen Tugas | Buat, edit, hapus, dan kelola tugas dengan mudah |
| 🎯 Kanban Board | Tampilan board dengan drag & drop |
| 📋 Multi View | Tampilan List dan Tabel |
| 🏷️ Status Kustom | Tambah status sesuai kebutuhan |
| 📁 Kategori | Kelompokkan tugas berdasarkan kategori |
| ⚡ Prioritas | Rendah, Sedang, Tinggi |
| 🔍 Filter | Filter berdasarkan status, prioritas, kategori |
| 📊 Laporan | Statistik dan laporan tugas |
| 📝 Log Aktivitas | Riwayat semua perubahan |

---

## 📦 Persyaratan Sistem

- PHP 8.1 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Composer
- Web Server (Apache/Nginx) atau Laragon

---

## 🚀 Instalasi

### 1. Download Project

**Opsi A - Download ZIP:**
- Download ZIP dari repository
- Extract ke folder web server (contoh: `C:\laragon\www\TaskTracker`)

**Opsi B - Git Clone:**
```bash
git clone https://github.com/kanebokering1/TaskTracker.git
cd TaskTracker
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `env` menjadi `.env`:

```bash
# Linux/Mac
cp env .env

# Windows
copy env .env
```

Edit file `.env` dan sesuaikan konfigurasi:

```env
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = task_tracker
database.default.username = root
database.default.password = 
```

### 4. Buat Database

Buat database baru di MySQL:

```sql
CREATE DATABASE task_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Jalankan Migrasi

```bash
php spark migrate
```

### 6. Jalankan Seeder (Opsional)

Untuk data demo:

```bash
php spark db:seed DemoSeeder
```

### 7. Jalankan Aplikasi

```bash
php spark serve --port=8080
```

Buka browser dan akses: **http://localhost:8080**

---

## 🔐 Akun Demo

Jika menggunakan DemoSeeder:

| Email | Password |
|-------|----------|
| `demo@example.com` | `password` |

---

## 📁 Struktur Project

```
TaskTracker/
├── app/
│   ├── Controllers/        # Controller aplikasi
│   ├── Models/             # Model database
│   ├── Views/              # Template view
│   │   ├── layouts/        # Layout utama
│   │   ├── auth/           # Halaman login/register
│   │   ├── dashboard/      # Dashboard
│   │   ├── tasks/          # Halaman tugas
│   │   ├── categories/     # Halaman kategori
│   │   ├── statuses/       # Halaman status
│   │   ├── reports/        # Halaman laporan
│   │   └── activities/     # Halaman aktivitas
│   ├── Database/
│   │   ├── Migrations/     # File migrasi
│   │   └── Seeds/          # File seeder
│   ├── Filters/            # Auth filter
│   └── Config/             # Konfigurasi app
├── public/                 # File publik (index.php)
├── writable/               # Log, cache, session
├── .env                    # Environment config
└── composer.json           # Dependencies
```

---

## 🛠️ Teknologi

- **Backend:** CodeIgniter 4
- **Frontend:** AdminLTE 3, Bootstrap 4
- **Database:** MySQL
- **JavaScript:** jQuery, SortableJS, Chart.js, SweetAlert2, DataTables

---

## 📄 Lisensi

Project ini dilisensikan di bawah [MIT License](LICENSE).

---

<p align="center">
  Made with ❤️ using CodeIgniter 4
</p>
