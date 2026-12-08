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