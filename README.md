# SIMPUS - Sistem Informasi Manajemen Puskesmas

![PHP Version](https://img.shields.io/badge/PHP-8.3%2B-blue)
![Database](https://img.shields.io/badge/MySQL-MariaDB-orange)
![License](https://img.shields.io/badge/License-Private-red)

**SIMPUS** adalah solusi sistem informasi manajemen kesehatan terpadu yang dirancang untuk Puskesmas dan Klinik Pratama. Aplikasi ini mendigitalisasi seluruh alur pelayanan mulai dari pendaftaran pasien, rekam medis elektronik (RME), farmasi, hingga kasir dalam satu platform terintegrasi.

---

## 🌟 Fitur Utama

### 🏥 Pelayanan Klinis (Medical Care)
-   **Pendaftaran Cerdas**: Pencarian cepat pasien lama (NIK/No RM) dan registrasi pasien baru.
-   **Screening Perawat**: Input data vital (TTV) digital sebelum masuk ruang dokter.
-   **E-Rekam Medis (RME)**:
    -   Riwayat medis pasien terpusat.
    -   Diagnosa menggunakan standar ICD-10.
    -   Input tindakan dan resep elektronik.
-   **Surat Keterangan**: Cetak otomatis Surat Sakit, Sehat, dan Rujukan.

### 💊 Manajemen Farmasi (Pharmacy)
-   **Bridging Resep**: Resep dari dokter langsung masuk ke sistem Apotek.
-   **Inventory Control**: Stok obat berkurang otomatis saat diproses (FIFO).
-   **Notifikasi Stok**: Pemantauan real-time ketersediaan obat.

### 💰 Keuangan (Billing)
-   **One-Gate Payment**: Semua tagihan (Jasa Poli + Tindakan + Obat) dalam satu struk.
-   **Laporan Keuangan**: Rekap pendapatan harian/bulanan yang akurat.

### 📊 Manajemen & Laporan (Executive)
-   **Display Antrian TV**: Halaman khusus untuk layar ruang tunggu.
-   **Laporan 10 Besar Penyakit**: Analisis data kesehatan wilayah.
-   **Manajemen User**: Hak akses berjenjang (RBAC).

---

## 💻 Spesifikasi Teknis

-   **Backend**: PHP 8.x (Native MVC Architecture)
-   **Database**: MySQL / MariaDB
-   **Frontend**: Bootstrap 5 + jQuery
-   **Plugins**: Select2 (Searchable Select), SweetAlert2 (Notifications), Chart.js (Analytics)
-   **Printer**: Support Thermal Printer 58mm/80mm & Inkjet A4.

---

## 🚀 Panduan Instalasi (Localhost)

1.  **Persiapan Lingkungan**
    -   Pastikan terinstall Web Server (XAMPP/Laragon/cPanel).
    -   Pastikan ekstensi PHP aktif: `pdo_mysql`, `gd`, `mbstring`.

2.  **Setup File**
    -   Letakkan folder `antigravity` di dalam `htdocs` atau `www`.

3.  **Setup Database**
    -   Buat database baru: `simpus_db`.
    -   Import file `simpus_db.sql` ke database tersebut.
    -   _File SQL ini berisi struktur tabel, data master (ICD-10, Obat), dan user default._

4.  **Konfigurasi Koneksi**
    -   Buka `config/database.php`. Sesuaikan user/password database Anda.
    ```php
    $host = 'localhost';
    $username = 'root';
    $password = ''; // Isi jika ada
    $database = 'simpus_db';
    ```

5.  **Akses Aplikasi**
    -   Buka browser: `http://localhost/antigravity`

---

## 🌐 Panduan Deployment (Hosting)

Untuk mengonlinekan aplikasi ini ke hosting (cPanel/VPS):

1.  **Upload File**:
    -   Zip folder project dan upload ke `public_html` di File Manager.
    -   Ekstrak file.

2.  **Buat Database di Hosting**:
    -   Masuk ke "MySQL Databases". Buat database & user baru.
    -   Masuk ke phpMyAdmin hosting, import `simpus_db.sql`.

3.  **Konfigurasi `config/database.php`**:
    -   Sesuaikan `$username`, `$password`, dan `$database` dengan kredensial hosting.
    -   **PENTING**: Ubah fungsi `base_url` agar sesuai domain Anda (HTTPS).
    ```php
    function base_url($path = '') {
        // Ganti dengan domain asli Anda
        $root = "https://puskesmas-anda.com"; 
        return $root . '/' . ltrim($path, '/');
    }
    ```

4.  **Security Checklist**:
    -   [ ] Ganti password semua akun default.
    -   [ ] Hapus file `simpus_db.sql` dari server agar tidak di-download orang lain.

---

## 🔐 Akun Pengguna (Data Sesuai Database)

Gunakan akun berikut untuk login pertama kali. Segera ganti password di menu Profil.

| Role | Username | Password Default | Penjelasan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | Administrator Sistem |
| **Pendaftaran** | `loket` | `admin123` | Registrasi Pasien |
| **Poli Umum** | `dr_umum` | `admin123` | Dokter Umum |
| **Poli Gigi** | `dr_gigi` | `admin123` | Dokter Gigi |
| **Poli KIA** | `dr_kia` | `admin123` | Bidan/Dokter KIA |
| **Perawat** | `perawat` | `admin123` | Screening Vital Sign |
| **Apoteker** | `apoteker` | `admin123` | Farmasi & Stok Obat |

---

## 📘 Panduan Penggunaan (User Manual)

Untuk panduan operasional lengkap bagi pengguna (Dokter, Perawat, Kasir, Apoteker), silakan baca dokumen terpisah:

👉 **[BACA PANDUAN APLIKASI (PANDUAN_APLIKASI.md)](PANDUAN_APLIKASI.md)**

Dokumen tersebut berisi langkah-langkah detail beserta screenshot (jika ada) untuk:
1.  Pendaftaran Pasien
2.  Screening Tanda Vital
3.  Input Rekam Medis Dokter
4.  Proses Farmasi
5.  Pembayaran Kasir

---
**Simpus Professional V1.0**
*Copyright © 2026. All Rights Reserved.*
