# KostHub — Sistem Manajemen Operasional & Penagihan Properti Kost

**KostHub** adalah aplikasi web berbasis **Laravel 12** yang dirancang untuk mengotomatisasi pengelolaan properti kost secara menyeluruh—mulai dari manajemen unit kamar dan fasilitas, proses *check-in* / *check-out* penghuni, pencatatan meteran utilitas (listrik & air), penerbitan tagihan bulanan otomatis beserta kalkulasi denda keterlambatan, verifikasi bukti pembayaran, pelaporan kerusakan fasilitas (*ticketing*), hingga laporan laba rugi operasional.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Arsitektur & Teknologi](#arsitektur--teknologi)
- [Hak Akses & Role Pengguna](#hak-akses--role-pengguna)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Panduan Instalasi](#panduan-instalasi)
- [Struktur Modul Aplikasi](#struktur-modul-aplikasi)
- [Alur Kerja Sistem (Business Workflow)](#alur-kerja-sistem-business-workflow)
- [Keamanan & Penyimpanan Berkas](#keamanan--penyimpanan-berkas)

---

## Fitur Utama

### 1. Manajemen Master Kamar & Fasilitas
- Pengelolaan unit kamar berdasarkan lantai, nomor kamar, tipe kamar, tarif sewa bulanan, dan status ketersediaan (`available`, `occupied`, `maintenance`).
- Konfigurasi master fasilitas dinamis yang dapat ditambah atau dihapus dan dikaitkan ke masing-masing unit kamar.
- Validasi pemformatan mata uang Rupiah otomatis pada input tarif dan biaya.

### 2. Manajemen Kontrak Sewa (*Check-In* & *Check-Out*)
- Proses *check-in* terintegrasi yang sekaligus membuat akun penghuni baru, menyimpan profil darurat dan berkas KTP secara privat, mencatat angka meteran awal listrik (kWh) dan air (m³), serta mengubah status kamar menjadi terisi (*occupied*) dalam satu transaksi database atomik.
- Proses *check-out* yang menutup kontrak aktif, menonaktifkan akses penghuni lama, dan mengembalikan status kamar menjadi kosong (*available*).

### 3. Pencatatan Meteran Utilitas (Listrik & Air)
- Pencatatan massal (*bulk input*) angka meteran listrik (kWh) dan air (m³) per periode bulan dan tahun.
- Kalkulasi otomatis selisih pemakaian dari bulan sebelumnya serta estimasi biaya berdasarkan tarif dasar properti secara *real-time* di antarmuka pengguna.
- Opsi sekali klik untuk menyimpan catatan meteran sekaligus menerbitkan tagihan bulanan.

### 4. Penagihan Otomatis & Verifikasi Pembayaran
- Penerbitan tagihan bulanan otomatis (`BillingService`) yang menggabungkan biaya sewa kamar, pemakaian listrik, pemakaian air, serta perhitungan denda keterlambatan harian (*daily late fee*).
- **Pembayaran Nominal Pasti (*Fixed Amount*):** Penghuni mengunggah bukti transfer (JPG, PNG, atau PDF) dengan nominal yang dikunci otomatis sesuai total tagihan guna mencegah selisih transfer.
- Alur verifikasi bukti transfer oleh pengelola (`approved` / `rejected` beserta alasan penolakan) dengan pembaruan status tagihan menjadi lunas (`paid`) secara otomatis.

### 5. Tiket Komplain & Perbaikan Fasilitas
- Penghuni dapat melaporkan kendala kamar dengan tingkat urgensi (**Tidak Mendesak**, **Segera**, **Darurat**) dan melampirkan foto kondisi awal.
- Pengelola/teknisi dapat memperbarui progres penanganan (**Menunggu**, **Dikerjakan**, **Selesai**), mencatat biaya perbaikan, mengunggah foto hasil perbaikan, dan menambahkan catatan teknis.

### 6. Laporan Keuangan Operasional
- Ringkasan laba rugi (*Net Profit*) bulanan yang menghitung total pemasukan dari tagihan lunas (rincian sewa, listrik & air, denda) dikurangi total pengeluaran biaya perbaikan fasilitas.
- Mendukung tampilan cetak / ekspor PDF langsung dari browser.

### 7. Antarmuka Modern & Responsif
- Dibangun dengan komponen UI kustom berbasis **Tailwind CSS** dan **Alpine.js**, dilengkapi *custom dropdown select*, notifikasi *floating toast* otomatis, serta modal konfirmasi tindakan destruktif.

---

## Arsitektur & Teknologi

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 12.x (PHP 8.2+) |
| **Database** | MySQL / MariaDB |
| **Frontend & Interaktivitas** | Blade Templates, Tailwind CSS, Alpine.js |
| **Build Tool** | Vite |
| **Manajemen Hak Akses** | Spatie Laravel Permission (`role` & `permission`) |
| **Autentikasi** | Laravel Breeze |

---

## Hak Akses & Role Pengguna

Aplikasi menerapkan kontrol akses berbasis peran (*Role-Based Access Control* / RBAC):

1. **Owner / Pemilik Kost**
   - Akses penuh ke seluruh modul: pengaturan tarif & rekening properti, master kamar & fasilitas, kontrak sewa, pencatatan meteran, penerbitan & verifikasi tagihan, penanganan tiket perbaikan, serta laporan keuangan.
2. **Penjaga / Pengelola Kost**
   - Mengelola operasional harian: kontrak *check-in*/*check-out*, pencatatan meteran listrik & air, verifikasi bukti pembayaran, serta pemrosesan tiket perbaikan fasilitas.
3. **Penghuni Kost**
   - Mengakses ringkasan kontrak aktif, melihat rincian tagihan bulanan, mengunggah bukti pembayaran, serta membuat dan memantau status laporan kerusakan fasilitas kamar.

---

## Prasyarat Sistem

Pastikan lingkungan pengembangan atau server Anda memenuhi spesifikasi berikut:

- **PHP** >= 8.2 (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`)
- **Composer** >= 2.x
- **Node.js** >= 18.x & **NPM**
- **MySQL** >= 8.0 atau **MariaDB** >= 10.6

---

## Panduan Instalasi

1. **Clone Repositori**
   ```bash
   git clone [https://github.com/username/kosthub.git](https://github.com/username/kosthub.git)
   cd kosthub

    Instal Dependensi PHP & JavaScript
    Bash

    composer install
    npm install

    Konfigurasi Environment
    Salin berkas .env.example menjadi .env dan sesuaikan koneksi database Anda:
    Bash

    cp .env.example .env
    php artisan key:generate

    Ubah bagian konfigurasi database di .env:
    Cuplikan kode

    APP_NAME="KostHub"
    APP_TIMEZONE="Asia/Jakarta"

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=kosthub
    DB_USERNAME=root
    DB_PASSWORD=

    Migrasi Database & Seeding Data Awal
    Jalankan migrasi tabel beserta seeder untuk membuat role, permission, pengaturan properti awal, dan akun bawaan:
    Bash

    php artisan migrate --seed

    Buat Symbolic Link Storage
    Diperlukan untuk menampilkan foto kerusakan dan hasil perbaikan pada modul tiket:
    Bash

    php artisan storage:link

    Compile Aset & Jalankan Server Lokal
    Bash

    npm run build
    php artisan serve

    Aplikasi dapat diakses melalui http://127.0.0.1:8000.

Struktur Modul Aplikasi
Plaintext

app/
├── Http/Controllers/
│   ├── DashboardController.php         # Ringkasan statistik hunian & keuangan
│   ├── RoomController.php              # CRUD master unit kamar
│   ├── FacilityController.php          # CRUD master fasilitas kamar
│   ├── TenantContractController.php    # Alur check-in, check-out, & akses KTP privat
│   ├── MeterReadingController.php      # Pencatatan meteran listrik & air bulanan
│   ├── InvoiceController.php           # Generate tagihan, upload bukti, & verifikasi bayar
│   ├── MaintenanceTicketController.php # Laporan kerusakan & progres perbaikan
│   ├── FinancialReportController.php   # Laporan pemasukan, pengeluaran, & laba bersih
│   └── PropertySettingController.php   # Konfigurasi tarif dasar & rekening bank
├── Models/                             # Eloquent models (Room, Contract, Invoice, dll.)
└── Services/
    └── BillingService.php              # Kalkulasi tagihan bulanan & denda keterlambatan

resources/views/
├── components/
│   └── select.blade.php                # Komponen dropdown kustom berbasis Alpine.js
├── layouts/
│   └── app.blade.php                   # Layout utama dengan floating toast & confirm modal
├── contracts/                          # Antarmuka manajemen kontrak & check-in
├── invoices/                           # Antarmuka tagihan & verifikasi pembayaran
├── meters/                             # Antarmuka pencatatan meteran utilitas
├── reports/                            # Antarmuka laporan keuangan
├── rooms/                              # Antarmuka master unit kamar
├── settings/                           # Antarmuka pengaturan properti & fasilitas
└── tickets/                            # Antarmuka tiket komplain & perbaikan

Alur Kerja Sistem (Business Workflow)

    Inisialisasi Properti: Owner mengatur nama kost, tarif per kWh listrik, tarif per m³ air, nominal denda keterlambatan harian, tanggal jatuh tempo default, serta informasi rekening tujuan transfer.

    Registrasi Unit & Penghuni: Pengelola menambahkan unit kamar beserta fasilitasnya, lalu melakukan check-in penghuni baru dengan mencatat angka meteran awal.

    Siklus Penagihan Bulanan:

        Pada akhir periode bulan, pengelola menginput angka meteran listrik dan air terkini pada menu Meteran.

        Sistem menghitung selisih pemakaian dan menerbitkan Invoice dengan rincian item (Sewa Kamar + Listrik + Air).

        Penghuni melakukan transfer sesuai nominal pasti tagihan dan mengunggah bukti transfer.

        Pengelola memverifikasi bukti transfer; jika disetujui, status tagihan berubah menjadi Paid (Lunas) dan tercatat dalam laporan pemasukan.

    Pemeliharaan Fasilitas: Penghuni mengajukan tiket perbaikan jika terjadi kerusakan. Biaya perbaikan yang diinput pengelola saat menyelesaikan tiket otomatis tercatat sebagai komponen pengeluaran pada Laporan Keuangan.