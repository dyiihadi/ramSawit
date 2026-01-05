# 🌴 Sistem Informasi Manajemen Ram Sawit (SIM-RAM)

![Build Status](https://img.shields.io/badge/build-passing-brightgreen)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-3.0-blue)
![License](https://img.shields.io/badge/license-MIT-green)

**SIM-RAM (Sistem Informasi Manajemen Ram Sawit)** adalah aplikasi berbasis web yang dirancang untuk mendigitalkan dan mengintegrasikan seluruh operasional bisnis **jual beli Kelapa Sawit (Ram)**.
Sistem ini mencakup proses **pembelian dari petani**, **penjualan ke pabrik**, **manajemen keuangan**, **penggajian karyawan**, serta **portal transparansi untuk sopir dan petani**.

Aplikasi ini cocok digunakan oleh usaha ram sawit skala kecil hingga menengah yang membutuhkan **kontrol keuangan, transparansi, dan akurasi data secara real-time**.

---

## 📋 Daftar Isi

-   [Fitur Unggulan](#-fitur-unggulan)
-   [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
-   [Struktur Hak Akses (Roles)](#-struktur-hak-akses-roles)
-   [Prasyarat Sistem](#-prasyarat-sistem)
-   [Panduan Instalasi](#-panduan-instalasi)
-   [Akun Demo (Seeder)](#-akun-demo-seeder)
-   [Alur Kerja Sistem](#-alur-kerja-sistem)
-   [Troubleshooting](#-troubleshooting)
-   [Lisensi](#-lisensi)

---

## 🌟 Fitur Unggulan

### 1. Operasional Utama

-   **Transaksi Pembelian (Inbound)**
    Input timbangan sawit dari petani/supplier dengan perhitungan otomatis (Bruto, Tara, Netto, Potongan, Harga).
-   **Pengiriman / Penjualan (Outbound)**
    Manajemen Delivery Order (DO) ke pabrik, termasuk uang jalan sopir dan rekonsiliasi timbangan pabrik.
-   **Cetak Dokumen**
    Cetak nota pembelian dan surat jalan (DO).

### 2. Manajemen Keuangan

-   **Cashflow System**
    Pencatatan otomatis uang masuk dan keluar dengan saldo kas real-time.
-   **Audit Keuangan**
    Laporan laba rugi sederhana dan histori transaksi kas.
-   **Hutang & Piutang**
    Manajemen hutang petani dan piutang dari pabrik.

### 3. Manajemen SDM (HR)

-   **Penggajian (Payroll)**
    Gaji fleksibel (gaji tetap atau borongan per trip).
-   **Manajemen User**
    CRUD Admin, Karyawan, dan Petani.
-   **Audit Trail**
    Log aktivitas Create, Update, dan Delete lengkap dengan data sebelum dan sesudah perubahan.

### 4. Portal Khusus

-   **Portal Owner**
    Dashboard eksekutif, laporan keuangan, dan audit log (read-only).
-   **Portal Sopir**
    Riwayat trip dan status pembayaran gaji.
-   **Portal Petani**
    Riwayat penjualan sawit dan transparansi harga.

---

## 🛠 Teknologi yang Digunakan

-   **Backend:** Laravel 10
-   **Frontend:** Blade Templates
-   **Styling:** Tailwind CSS
-   **Interactivity:** Alpine.js
-   **Database:** MySQL / MariaDB
-   **Icons:** Heroicons
-   **Build Tool:** Vite

---

## 🔐 Struktur Hak Akses (Roles)

Sistem menggunakan **Role-Based Access Control (RBAC)** dengan 5 level akses:

| Role ID | Nama Role          | Deskripsi                                                    |
| ------- | ------------------ | ------------------------------------------------------------ |
| 1       | Administrasi (Ops) | Kasir lapangan: input timbangan, DO, biaya operasional, gaji |
| 2       | Administrator (IT) | Super Admin dengan akses penuh                               |
| 3       | Owner              | Pemilik usaha, akses laporan dan dashboard (read-only)       |
| 4       | Petani / Supplier  | Portal petani (riwayat transaksi pribadi)                    |
| 5       | Karyawan           | Portal karyawan/sopir (gaji & trip)                          |

---

## 💻 Prasyarat Sistem

-   PHP >= 8.1
-   Composer
-   MySQL / MariaDB
-   Node.js & NPM

---

## 🚀 Panduan Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username-anda/nama-repo.git
cd nama-repo
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ramsawit_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Key & Storage Link

```bash
php artisan key:generate
php artisan storage:link
```

### 5. Migrasi & Seeder Database

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Aplikasi

```bash
php artisan serve
npm run dev
```

Akses aplikasi melalui:
[http://localhost:8000](http://localhost:8000)

---

## 👤 Akun Demo (Seeder)

Password default: **123456**

| Role              | Email                                           |
| ----------------- | ----------------------------------------------- |
| Super Admin       | [admin@ramsawit.com](mailto:admin@ramsawit.com) |
| Admin Operasional | [kasir@ramsawit.com](mailto:kasir@ramsawit.com) |
| Owner             | [owner@ramsawit.com](mailto:owner@ramsawit.com) |
| Sopir             | [sopir@ramsawit.com](mailto:sopir@ramsawit.com) |

---

## 🔄 Alur Kerja Sistem

1. Input modal awal
2. Pembelian sawit dari petani (saldo kas berkurang)
3. Pembuatan DO dan pemberian uang jalan
4. Input timbangan pabrik (DO selesai)
5. Pembayaran gaji sopir
6. Monitoring laporan oleh owner

---

## ❓ Troubleshooting

**Tampilan CSS tidak muncul**
Pastikan `npm run dev` berjalan atau jalankan `npm run build` di production.

**Error kolom database tidak ditemukan**
Jalankan ulang migrasi:

```bash
php artisan migrate:fresh --seed
```

**File/foto tidak muncul**
Pastikan storage sudah di-link:

```bash
php artisan storage:link
```

---

## 📄 Lisensi

Proyek ini menggunakan **MIT License** dan bebas dikembangkan sesuai kebutuhan bisnis.

---

Dibuat dengan ❤️ untuk **Efisiensi & Transparansi Bisnis Sawit**
