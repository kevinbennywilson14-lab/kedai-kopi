# ☕ Kedai Kopi Mantap - Point of Sales & Admin Panel

Sebuah aplikasi berbasis Web Point of Sales (POS) dan Sistem Manajemen Kedai Kopi yang dirancang dengan antarmuka yang modern, responsif, dan elegan. Dibangun menggunakan PHP Native (PDO) dan MySQL.

![Versi](https://img.shields.io/badge/version-1.0.0-blue.svg)
![PHP](https://img.shields.io/badge/PHP-%3E%3D%207.4-8892BF.svg)
![MySQL](https://img.shields.io/badge/MySQL-Supported-F29111.svg)

---

## ✨ Fitur Utama

- **📊 Dashboard Analitik**: Pantauan real-time untuk pendapatan, menu terlaris, stok menipis, dan kinerja karyawan dengan grafik visual.
- **🛒 Point of Sales (Kasir)**: Antarmuka kasir yang mudah digunakan, dilengkapi kalkulasi otomatis dan dukungan Multi-Item.
- **☕ Manajemen Inventori**: Kelola data menu kopi, harga, hingga stok barang dengan mudah.
- **👥 Manajemen Pelanggan & Karyawan**: Pendataan profil pelanggan dan performa staf secara terpusat.
- **📈 Modul Laporan Lengkap**: Laporan mutasi transaksi, pendapatan, pengeluaran, serta pergerakan stok.
- **🎨 UI/UX Premium**: Dibekali sistem desain kustom bertema kedai kopi, *micro-animations*, dan notifikasi interaktif dari **SweetAlert2**.

---

## 🛠️ Persyaratan Sistem (Requirements)

Sebelum melakukan instalasi, pastikan sistem Anda telah memenuhi persyaratan berikut:
- **Web Server** lokal seperti [Laragon](https://laragon.org/) (Sangat direkomendasikan) atau XAMPP.
- **PHP** versi 7.4 atau yang lebih baru.
- **Database** MySQL atau MariaDB.
- Ekstensi PHP **PDO_MySQL** wajib aktif.

---

## 🚀 Panduan Instalasi (Installation Guide)

Ikuti langkah-langkah di bawah ini untuk memasang aplikasi Kedai Kopi di sistem lokal Anda:

### 1. Persiapkan Direktori
Pindahkan atau *clone* direktori sumber (source code) aplikasi ke dalam *document root* web server Anda.
- Untuk **Laragon**: `C:\laragon\www\kedai-kopi`
- Untuk **XAMPP**: `C:\xampp\htdocs\kedai-kopi`

### 2. Konfigurasi Database
Secara default, aplikasi akan mencoba terhubung ke database bernama `kedai_kopi` dengan *username* `root` dan tanpa *password*. 
Apabila Anda menggunakan konfigurasi yang berbeda, buka file `config.php` dan ubah detail sesuai konfigurasi server Anda:
```php
$host = 'localhost';
$db   = 'kedai_kopi';
$user = 'root';     // Sesuaikan dengan username DB Anda
$pass = '';         // Sesuaikan dengan password DB Anda
```

### 3. Buat Database Kosong
Buka antarmuka manajemen database Anda (seperti HeidiSQL atau phpMyAdmin), lalu buat satu buah database kosong dengan nama:
**`kedai_kopi`**

### 4. Eksekusi Skema Database (Auto-Setup)
Aplikasi ini dilengkapi dengan fitur _auto-migration_ yang akan mengonstruksi struktur tabel dan mengisi data (*seeder*) secara otomatis.
Buka *browser* Anda dan jalankan tautan berikut:
👉 `http://localhost/kedai-kopi/create_all_tables.php`

Tunggu hingga muncul pesan indikasi sukses berwarna hijau (✅).

### 5. Selesai!
Aplikasi siap untuk digunakan. Buka tautan utama aplikasi Anda:
👉 `http://localhost/kedai-kopi/`

---

## 🔐 Kredensial Login Default

Gunakan kredensial bawaan berikut untuk mengakses Admin Panel untuk pertama kalinya:

- **Username**: `admin`
- **Password**: `admin123`

> **Catatan Penting**: Sangat disarankan untuk segera mengubah kata sandi Anda atau menambahkan akun administrator baru melalui menu pengaturan demi keamanan sistem paska instalasi.

---

## 💻 Struktur Direktori

Gambaran singkat struktur aplikasi untuk memudahkan modifikasi:

```text
kedai-kopi/
├── admin/               # Area khusus Administrator Panel
│   ├── includes/        # Komponen header dan footer
│   ├── laporan/         # Modul laporan sistem terpisah
│   └── (file).php       # Halaman kelola seperti transaksi, menu, dll
├── assets/              # Aset statis front-end
│   └── css/
│       └── style.css    # Desain sistem kustom utama
├── config.php           # Pengaturan koneksi utama Database
├── create_all_tables.php# Skrip Instalasi Otomatis (Tabel & Dummy Data)
└── login.php            # Gerbang autentikasi
```

---

<p align="center">
  Dibuat dengan ❤️ untuk sistem manajemen bisnis FnB Anda. <br>
  &copy; 2026 Kedai Kopi Mantap. All Rights Reserved.
</p>
