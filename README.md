# SortiPay — Aplikasi Web Bank Sampah Digital

**SortiPay** adalah aplikasi web pengelolaan bank sampah digital berbasis poin dan penukaran barang yang dibangun menggunakan **Laravel 13**, **Blade**, **Tailwind CSS v4**, **Vite**, dan **SQLite**.

---

## Fitur Utama

### 1. Portal Nasabah (`USER`)
- **Dashboard Nasabah**: Saldo poin real-time, Kartu QR Member ID digital, total berat sampah disetor, estimasi CO₂ dicegah, dan tiket klaim aktif.
- **Katalog Tarif Sampah**: Daftar jenis & harga poin sampah dengan filter kategori (`Organik`, `Anorganik`, `Daur Ulang`, `Khusus / B3`).
- **Katalog Tukar Barang**: Grid hadiah (sembako, voucher, produk ramah lingkungan) dengan validasi saldo & reservasi stok atomik.
- **Riwayat Transaksi**: Tab terpisah untuk Riwayat Setor Sampah (rincian multi-item + snapshot tarif) dan Riwayat Tukar Barang (QR Klaim berlaku 7 hari + opsi batalkan & refund otomatis).

### 2. Operasional Petugas Posko (`OFFICER`)
- **POS Setor Sampah**: Pencarian nasabah real-time (Nama / No HP / Member Code), custom searchable dropdown jenis sampah, input multi-item, persentase kualitas fleksibel (`1%`–`100%` + preset cepat `100%`, `75%`, `50%`, `25%`), kalkulasi poin live, dan **Struk Digital siap cetak**.
- **Verifikasi Klaim Barang**: Lookup kode klaim, antrean tiket `PENDING`, tombol **Serahkan Barang & Selesaikan** (`COMPLETED`) atau **Batalkan & Refund** (`CANCELLED`).
- **Data Jenis Sampah**: Petugas dapat menambahkan jenis sampah baru langsung dari menu maupun tombol cepat di POS.

### 3. Panel Administrator (`ADMIN`)
- **Dashboard Analitik**: Total kg sampah masuk, poin beredar vs poin ditukar, grafik komposisi sampah per kategori, dan aktivitas buku besar poin terbaru.
- **Master Jenis Sampah & Katalog Barang**: CRUD lengkap dengan *snapshot* tarif (perubahan tarif tidak mengubah histori transaksi lama).
- **Manajemen Pengguna & Petugas**: Tambah akun (Admin/Petugas/Nasabah) dan fitur **Reset Kata Sandi**.
- **Audit Log Poin (Immutable Point Ledger)**: Catatan permanen seluruh mutasi kredit, debit, dan refund poin.

### 4. Keamanan & Pengaturan Akun (Semua Role)
- **Detail & Pengaturan Akun (`/account`)**: Ubah nama lengkap, email, nomor HP, alamat, serta **Ganti Kata Sandi** dengan verifikasi kata sandi lama.
- **Konfirmasi Keluar Akun**: Modal konfirmasi setiap kali pengguna menekan tombol keluar.

---

## Prasyarat Sistem

Pastikan perangkat sudah terpasang:
- **PHP >= 8.3** (Laravel 13 mewajibkan PHP `^8.3` — cek dengan `php -v`)
- **Composer** (cek dengan `composer -V`)
- **Node.js >= 20 & NPM** (cek dengan `node -v` dan `npm -v`)
- **Git**

> **Catatan Pengguna XAMPP:** Jika `php -v` masih di bawah 8.3 (misalnya PHP 8.0/8.1/8.2), perbarui versi PHP XAMPP Anda atau gunakan **Laragon** / **Laravel Herd** dengan PHP 8.3+.

---

## 1. Cara Install Pertama Kali (Setelah `git clone`)

Folder `vendor/`, `node_modules/`, `public/build/`, file `.env`, dan database lokal `database/database.sqlite` tidak ikut di-push ke GitHub (standar proyek Laravel). Setelah clone, jalankan langkah berikut secara berurutan di **PowerShell** / **Terminal**:

```powershell
# 1. Clone repositori & masuk ke folder proyek
git clone https://github.com/lepi-da-vinci/SortiPay.git
cd SortiPay

# 2. Install dependensi PHP (membuat folder vendor/autoload.php)
composer install

# 3. Salin file konfigurasi .env dari template
copy .env.example .env

# 4. Generate application key Laravel
php artisan key:generate

# 5. Buat file database SQLite kosong
New-Item -ItemType File -Path database\database.sqlite -Force

# 6. Jalankan migrasi tabel & isi data demo (akun, jenis sampah, hadiah)
php artisan migrate --seed

# 7. Install dependensi frontend & build aset Tailwind CSS + QR Code
npm install
npm run build

# 8. Jalankan server pengembangan lokal
php artisan serve
```

Buka browser dan akses: **http://127.0.0.1:8000**

---

## 2. Cara Update Setelah `git pull` (Untuk Laptop yang Sudah Pernah Setup)

Jika sebelumnya Anda sudah pernah install proyek ini lalu ingin menarik update terbaru dari GitHub:

### A. Update Normal (Menjaga Data Database yang Sudah Ada)
Gunakan cara ini jika ada update tampilan, fitur, atau penambahan migrasi baru tanpa ingin menghapus data transaksi lokal Anda:

```powershell
# 1. Tarik kode terbaru dari GitHub
git pull origin main

# 2. Update dependensi jika ada paket baru
composer install
npm install

# 3. Jalankan migrasi baru (jika ada) tanpa menghapus data lama
php artisan migrate

# 4. Build ulang aset CSS & JS terbaru + bersihkan cache view
npm run build
php artisan view:clear
```

### B. Update Sekaligus Reset Database & Isi Ulang Data Demo Terbaru
Gunakan cara ini jika ada perubahan pada **Seeder / Akun Demo** (atau ingin mengembalikan database ke kondisi awal yang bersih):

```powershell
git pull origin main
php artisan migrate:fresh --seed
npm run build
php artisan view:clear
```

> **Perhatian:** `php artisan migrate:fresh --seed` akan **menghapus seluruh data lama di database lokal** lalu membuat ulang tabel dan mengisi ulang data demo terbaru.

Setelah selesai, refresh browser menggunakan **Hard Refresh (`Ctrl + Shift + R`)** agar CSS/JS terbaru langsung termuat.

---

## 3. Akun Demo (Kata Sandi Semua Akun: `password`)

| Role | Nama | Email | Kata Sandi | Member Code |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Angga Saputra | `admin@sortipay.id` | `password` | `SRT-2026-0001` |
| **Petugas Posko** | Zharazelsia Elsandy | `petugas@sortipay.id` | `password` | `SRT-2026-0002` |
| **Nasabah** | Muhamad Reza Fahlei | `reza@sortipay.id` | `password` | `SRT-2026-0003` |
| **Nasabah** | Dwi Cahaya Medika | `dwi@sortipay.id` | `password` | `SRT-2026-0004` |
| **Nasabah** | Reva Divayandri | `reva@sortipay.id` | `password` | `SRT-2026-0005` |

---

## 4. Menjalankan Pengujian Otomatis (PHPUnit)

Untuk memastikan seluruh alur aplikasi (RBAC, POS multi-item, persentase kualitas custom, penukaran barang, refund otomatis, profil, dan ganti sandi) berjalan normal:

```powershell
php artisan test --compact
```

---

## 5. Troubleshooting Masalah Umum

| Masalah | Penyebab | Solusi |
| :--- | :--- | :--- |
| `Failed opening required '.../vendor/autoload.php'` | Dependensi PHP belum di-install setelah `git clone`. | Jalankan `composer install`. |
| `Email atau kata sandi tidak sesuai.` saat login demo | Seeder belum dijalankan atau kata sandi akun pernah diubah. | Jalankan `php artisan migrate:fresh --seed`. |
| `Command "migrate:frash" is not defined` | Typo pada nama perintah. | Gunakan `fresh` (huruf **e**): `php artisan migrate:fresh --seed`. |
| Tampilan CSS / dropdown baru belum muncul setelah `git pull` | Aset Vite belum di-build ulang atau browser masih memakai cache lama. | Jalankan `npm run build` dan `php artisan view:clear`, lalu tekan `Ctrl + Shift + R` di browser. |
| `Unable to locate file in Vite manifest` | Folder `public/build` belum ada. | Jalankan `npm install` lalu `npm run build`. |
