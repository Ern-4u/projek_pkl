<p align="center">
  <img src="assets/img/logo.png" alt="Logo Sistem Akademik" width="120" onerror="this.src='assets/AdminLTE/dist/img/AdminLTELogo.png'">
</p>

<h1 align="center">Sistem Informasi Akademik & Presensi Perkuliahan Berbasis QR Code</h1>

<p align="center">
  <strong>Solusi Cerdas Manajemen Data Akademik, Kelas Mata Kuliah, dan Presensi Mahasiswa Real-Time</strong>
  <br>
  <em>Dikembangkan sebagai Projek Praktik Kerja Lapangan (PKL) — Program Studi Informatika, Fakultas Sains dan Teknologi</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-7.4%20|%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/AdminLTE-v3-blue?style=for-the-badge&logo=adminlte&logoColor=white" alt="AdminLTE 3">
  <img src="https://img.shields.io/badge/Bootstrap-4.6-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 4">
  <img src="https://img.shields.io/badge/QR%20Code-Dynamic%20Scanner-success?style=for-the-badge&logo=qrcode&logoColor=white" alt="QR Code">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

---

## 📑 Daftar Isi

- [Tentang Projek](#-tentang-projek)
- [Fitur Utama](#-fitur-utama)
  - [1. Keamanan & Autentikasi Ganda (Two-Step Authentication)](#1-keamanan--autentikasi-ganda-two-step-authentication)
  - [2. Modul Administrator (Admin)](#2-modul-administrator-admin)
  - [3. Modul Dosen Pengampu](#3-modul-dosen-pengampu)
  - [4. Modul Mahasiswa](#4-modul-mahasiswa)
  - [5. Manajemen Dokumen & Laporan](#5-manajemen-dokumen--laporan)
- [Alur Presensi QR Code](#-alur-presensi-qr-code)
- [Teknologi & Dependensi](#-teknologi--dependensi)
- [Struktur Direktori](#-struktur-direktori)
- [Panduan Instalasi & Konfigurasi](#-panduan-instalasi--konfigurasi)
  - [Prasyarat Sistem](#prasyarat-sistem)
  - [Langkah-Langkah Instalasi](#langkah-langkah-instalasi)
- [Akun & Kredensial Default](#-akun--kredensial-default)
- [Dukungan & Kontribusi](#-dukungan--kontribusi)

---

## 💡 Tentang Projek

**Sistem Informasi Akademik & Presensi Perkuliahan** adalah platform web berbasis PHP dan MySQL yang dirancang untuk mempermudah tata kelola data perkuliahan di lingkungan perguruan tinggi serta mengatasi permasalahan presensi manual yang rentan terhadap kecurangan (*titip absen*) dan inefisiensi waktu.

Dengan memanfaatkan **kode QR dinamis (Dynamic QR Code)** yang dihasilkan secara unik untuk setiap sesi pertemuan kuliah, mahasiswa dapat melakukan presensi secara mandiri dan *real-time* melalui pemindaian kamera ponsel cerdas atau laptop. Sistem ini dilengkapi dengan sistem hak akses bertingkat (**Role-Based Access Control**) dan verifikasi keamanan ganda (**PIN 2-Step Verification**) untuk memastikan privasi serta integritas data akademik.

---

## ✨ Fitur Utama

### 1. Keamanan & Autentikasi Ganda (Two-Step Authentication)
- 🔐 **Login 2 Tahap**: Kombinasi `Username` + enkripsi sandi `SHA1`, dilanjutkan dengan verifikasi **Security PIN** unik per pengguna.
- 🛡️ **Role-Based Access Control (RBAC)**: Pembatasan ketat hak akses direktori berdasarkan peran session pengguna:
  - Role **A** : Administrator
  - Role **D** : Dosen Pengampu
  - Role **M** : Mahasiswa
- 🔑 **Fitur Ganti Password Mandiri**: Setiap pengguna dapat memperbarui kata sandi akunnya kapan saja.

### 2. Modul Administrator (Admin)
- 📊 **Dashboard Utama**: Menampilkan ringkasan statistik master data sistem.
- 🎓 **Manajemen Tahun Akademik**: Pengelolaan periode perkuliahan (Tahun Akademik & Semester Ganjil/Genap) beserta status aktif.
- 🏢 **Manajemen Program Studi/Jurusan**: CRUD data jurusan di lingkungan fakultas.
- 📚 **Manajemen Mata Kuliah**: Pengelolaan kode matkul, nama matkul, bobot SKS, dan semester.
- 👨‍🏫 **Manajemen Data Dosen**: Pengelolaan NIK/NIDN, nama lengkap, kontak, email, jenis kelamin, foto profil, dan tombol reset password default.
- 👨‍🎓 **Manajemen Data Mahasiswa**: Pengelolaan NIM, nama lengkap, kontak, email, foto profil, pembuatan akun otomatis, dan tombol reset password.
- 👥 **Manajemen Akun User & Admin**: Pengelolaan multi-administrator sistem.
- 🏫 **Plotting Kelas Mata Kuliah**: Pembagian kelas kuliah, penentuan dosen pengampu, semester, dan alokasi mahasiswa ke dalam kelas (`detail_kelas`).

### 3. Modul Dosen Pengampu
- 📑 **Daftar Kelas Mata Kuliah**: Menampilkan seluruh kelas perkuliahan yang diampu pada semester berjalan.
- 📅 **Manajemen Sesi Pertemuan (1 - 16)**: Pembuatan sesi pertemuan kuliah secara fleksibel disertai judul materi dan tanggal pertemuan.
- 🔳 **Generator QR Code Dinamis**: Setiap pertemuan memiliki kode QR unik yang dibuat secara otomatis menggunakan library `phpqrcode`.
- ⏱️ **Kontrol Status Sesi Presensi**: Dosen dapat membuka (mengaktifkan) atau menutup (menonaktifkan) sesi presensi sewaktu-waktu.
- 📋 **Monitoring Presensi Real-Time**: Melihat daftar kehadiran mahasiswa secara langsung (Status: Hadir, Izin, Sakit, Alpa).
- ✏️ **Koreksi Kehadiran Manual**: Kemudahan mengubah status presensi mahasiswa jika ada alasan dispensasi atau kendala teknis.
- 🖨️ **Ekspor Rekapitulasi Presensi / Nilai (PDF)**: Cetak laporan daftar nilai dan rekap kehadiran mahasiswa lengkap dengan format resmi kop kampus.

### 4. Modul Mahasiswa
- 📱 **Scanner QR Presensi Real-Time**: Antarmuka pemindai QR Code interaktif langsung dari browser memanfaatkan kamera webcam/smartphone via `html5-qrcode`.
- ⚡ **Validasi Kehadiran Otomatis**:
  - Pengecekan status pertemuan (mencegah presensi saat sesi ditutup oleh dosen).
  - Proteksi presensi ganda (mencegah mahasiswa melakukan scan ulang).
  - Konfirmasi kehadiran seketika dengan status **Hadir (H)**.
- 👤 **Profil & Keamanan Akun**: Pengaturan data pribadi dan perubahan password.

### 5. Manajemen Dokumen & Laporan
- 📥 **Import Data Massal (Excel)**: Fasilitas import data Mahasiswa, Dosen, Matkul, dan Anggota Kelas via format Excel (`.xlsx` / `.xls`) menggunakan template standar.
- 📤 **Export Data ke Excel**: Download data master dan rekap dalam format spreadsheet.
- 📄 **Cetak Berkas PDF (FPDF)**:
  - Cetak Daftar Dosen & Mahasiswa resmi.
  - Cetak Surat Keterangan / Pengantar Mahasiswa.
  - Cetak Lembar Presensi & Rekapitulasi Nilai Kuliah.

---

## 🔄 Alur Presensi QR Code

```mermaid
sequenceDiagram
    autonumber
    actor Dosen
    actor Mahasiswa
    participant Sistem as Sistem (Server PKL)
    participant DB as Database MySQL

    Dosen->>Sistem: Buat Sesi Pertemuan Kuliah (cth: Pertemuan 1)
    Sistem->>DB: Inisialisasi record pertemuan & status default mahasiswa (Alpa)
    Dosen->>Sistem: Aktifkan status presensi pertemuan
    Sistem-->>Dosen: Generate Dynamic QR Code & Tampilkan di Layar
    Mahasiswa->>Sistem: Buka menu Presensi & aktifkan kamera scanner
    Mahasiswa->>Sistem: Scan QR Code di layar Dosen
    Sistem->>DB: Validasi sesi aktif & cek double attendance
    DB-->>Sistem: Update status_kehadiran = 'H' (Hadir)
    Sistem-->>Mahasiswa: Notifikasi "Berhasil Melakukan Presensi"
    Sistem-->>Dosen: Update daftar rekapitulasi kehadiran real-time
```

---

## 🛠️ Teknologi & Dependensi

| Kategori | Teknologi / Pustaka | Keterangan |
| :--- | :--- | :--- |
| **Bahasa Pemrograman** | [PHP](https://www.php.net/) (v7.4 - v8.x) | Bahasa pemrograman utama sisi server (Native & OOP) |
| **Database** | [MySQL / MariaDB](https://mariadb.org/) | Sistem manajemen basis data relasional (Driver `mysqli`) |
| **Frontend Framework** | [Bootstrap 4.6](https://getbootstrap.com/) | Kerangka kerja tampilan responsif |
| **Admin Template** | [AdminLTE v3](https://adminlte.io/) | Dashboard antarmuka modern dan interaktif |
| **Icons & UI** | FontAwesome 5, Bootstrap Icons, SweetAlert2 | Notifikasi interaktif dan iconografi |
| **QR Code Generator** | `phpqrcode` (PHP QR Code Library) | Library pembuatan file gambar QR Code dinamis |
| **QR Code Scanner** | [html5-qrcode](https://github.com/mebjas/html5-qrcode) | Pemindai QR Code berbasis JavaScript pada browser |
| **Excel Handler** | [PhpSpreadsheet](https://github.com/PHPOffice/PhpSpreadsheet) / PHPExcel | Pemrosesan import & export file Excel (`.xls`, `.xlsx`) |
| **PDF Generator** | [FPDF](http://www.fpdf.org/) | Library pembuatan dokumen dan laporan cetak berformat PDF |
| **Dependency Manager** | [Composer](https://getcomposer.org/) & [NPM](https://www.npmjs.com/) | Manajemen pustaka PHP dan aset JavaScript |

---

## 📂 Struktur Direktori

```text
pkl/
├── assets/                          # Aset statis aplikasi
│   ├── AdminLTE/                    # Komponen tema, CSS, JS, dan plugin AdminLTE 3
│   ├── foto_dosen/                  # Direktori penyimpanan foto profil dosen
│   ├── foto_mahasiswa/              # Direktori penyimpanan foto profil mahasiswa
│   ├── fpdf/                        # Library FPDF untuk pembuatan laporan PDF
│   ├── img/                         # Logo institusi dan aset grafis
│   ├── phpqrcode/                   # Library generator QR Code PHP
│   └── php_excel/                   # Library pendukung manipulasi Excel
├── database/                        # Konfigurasi & skema basis data
│   ├── config.php                   # Konfigurasi koneksi database & base_url
│   └── pkl.sql                      # Skrip SQL skema tabel dan akun default
├── data_admin_administrator/        # Modul CRUD akun administrator sistem
├── data_akademik/                   # Modul manajemen tahun akademik & semester
├── data_jurusan/                    # Modul manajemen program studi / jurusan
├── data_matkul/                     # Modul manajemen mata kuliah & SKS
├── data_dosen/                      # Modul manajemen biodata & akun dosen
├── data_mahasiswa/                  # Modul manajemen biodata & akun mahasiswa
├── admin_kelas_matkul/              # Modul plotting kelas kuliah (Admin)
├── admin_detail_kelas_matkul/       # Modul pembagian mahasiswa ke dalam kelas (Admin)
├── admin_ganti_password/            # Modul ganti password akun Administrator
├── dosen_kelas_matkul/              # Modul pengelolaan kelas & pertemuan (Dosen)
│   ├── qr/                          # Direktori penyimpanan cache QR code pertemuan
│   ├── pertemuan.php                # Manajemen sesi pertemuan & toggle QR
│   ├── presensi.php                 # Tampilan QR Code & monitoring kehadiran
│   └── nilai_pdf.php                # Ekspor rekap nilai & kehadiran ke PDF
├── dosen_detail_kelas_matkul/       # Rincian mahasiswa dalam kelas (Dosen)
├── dosen_ganti_password/            # Modul ganti password akun Dosen
├── mhs_presensi/                    # Modul scanner QR presensi via kamera (Mahasiswa)
├── mhs_ganti_password/              # Modul ganti password akun Mahasiswa
├── home_admin/                      # Halaman dashboard utama Administrator
├── home_dosen/                      # Halaman dashboard Dosen Pengampu
├── home_mahasiswa/                  # Halaman dashboard Mahasiswa
├── src/                             # Source code kelas PSR-4
├── vendor/                          # Dependensi Composer (PhpSpreadsheet, dll)
├── composer.json                    # Konfigurasi dependensi Composer
├── package.json                     # Konfigurasi dependensi Node.js / library frontend
├── index.php                        # Halaman portal login & verifikasi PIN 2-Step
├── logout.php                       # Handler terminasi sesi login
└── README.md                        # Dokumentasi resmi repositori
```

---

## 🚀 Panduan Instalasi & Konfigurasi

### Prasyarat Sistem
Pastikan perangkat Anda telah terpasang:
- **Web Server & PHP**: [Laragon](https://laragon.org/) (Sangat Disarankan) atau [XAMPP](https://www.apachefriends.org/) dengan PHP **7.4** s.d. **8.2**.
- **Database Server**: MySQL atau MariaDB.
- **Composer**: [GetComposer.org](https://getcomposer.org/) (untuk instalasi dependensi backend).
- **Web Browser Modern**: Google Chrome, Mozilla Firefox, atau Microsoft Edge (mendukung akses kamera untuk pemindaian QR).

### Langkah-Langkah Instalasi

1. **Clone atau Unduh Repositori**
   Tempatkan repositori di folder *document root* web server lokal Anda:
   - Jika menggunakan **Laragon**: `C:\laragon\www\pkl` atau `D:\laragon\www\pkl`
   - Jika menggunakan **XAMPP**: `C:\xampp\htdocs\pkl`

   ```bash
   git clone https://github.com/Ern-4u/pkl.git
   cd pkl
   ```

2. **Pasang Dependensi Composer**
   Jalankan perintah berikut di dalam direktori projek untuk mengunduh pustaka `phpoffice/phpspreadsheet`:
   ```bash
   composer install
   ```

3. **Impor Basis Data (Database Setup)**
   - Buka **phpMyAdmin** atau GUI Database favorit Anda (HeidiSQL, DBeaver, Navicat).
   - Buat database baru bernama **`pkl`**.
   - Impor berkas SQL yang telah disediakan:
     ```text
     database/pkl.sql
     ```
   - *Atau via Command Line / Terminal:*
     ```bash
     mysql -u root -p pkl < database/pkl.sql
     ```

4. **Konfigurasi Koneksi Database**
   Buka file [database/config.php](file:///d:/laragon/www/pkl/database/config.php) dan sesuaikan kredensial server Anda:
   ```php
   $conn = mysqli_connect("localhost", "root", "", "pkl");

   function base_url($url = null) {
       $base_url = "http://localhost/pkl/"; // Sesuaikan dengan URL lokal Anda
       if ($url) {
           return $base_url . ltrim($url, '/');
       } else {
           return $base_url;
       }
   }
   ```

5. **Jalankan Aplikasi**
   - Pastikan service **Apache** dan **MySQL** pada Laragon/XAMPP dalam status **Running**.
   - Buka peramban (browser) dan akses:
     ```text
     http://localhost/pkl/
     ```

---

## 🔑 Akun & Kredensial Default

Setelah mengimpor `pkl.sql`, Anda dapat masuk menggunakan akun bawaan berikut:

| Peran (Role) | Username | Password Bawaan | PIN Keamanan | Catatan Hak Akses |
| :--- | :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin` | `1234` | Akses penuh seluruh master data, plotting kelas, dan user |
| **Dosen** *(Baru)* | NIK / NIDN | Sama dengan NIK | `3333` | Kelola pertemuan kelas, generate QR, & rekap presensi |
| **Mahasiswa** *(Baru)* | NIM | Sama dengan NIM | `2222` | Akses dashboard mahasiswa & scan QR presensi kuliah |

> [!NOTE]
> - Sistem menggunakan enkripsi `SHA1` untuk kata sandi.
> - Saat akun Dosen atau Mahasiswa baru ditambahkan oleh Admin, kata sandi awal secara otomatis disetel sama dengan NIK atau NIM yang bersangkutan.
> - Sangat disarankan untuk segera mengganti kata sandi dan PIN default setelah berhasil login pertama kali.

---

## 🤝 Dukungan & Kontribusi

Projek ini dibangun untuk mempermudah kegiatan akademik perkuliahan. Kontribusi dalam bentuk *bug reports*, saran fitur, maupun *pull requests* sangat diapresiasi!

Jika repositori ini bermanfaat, jangan lupa untuk memberikan ⭐️ **Star** pada projek ini!

---

<p align="center">
  Dibuat dengan dedikasi untuk kemajuan teknologi informasi pendidikan.
</p>
