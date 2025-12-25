# SI Karyawan (Sistem Absensi)

**Dibuat dengan Laravel 12 & PHP 8.4.5** ✅

---

## 📌 Ringkasan

Sistem absensi karyawan sederhana dengan role Admin dan Karyawan. README ini berisi panduan cepat untuk menjalankan proyek secara lokal, mengisi data demo, dan akun demo untuk mencoba fitur aplikasi.

---

## 🛠️ Persyaratan

-   PHP 8.4.5
-   Composer
-   MySQL (atau MariaDB)
-   Node.js & npm (untuk asset)
-   XAMPP (opsional, untuk Windows)

---

## ⚙️ Konfigurasi PHP (wajib & direkomendasikan)

Agar aplikasi berjalan dengan baik, pastikan PHP Anda memiliki ekstensi yang diperlukan dan pengaturan php.ini yang sesuai.

### 🔧 Ekstensi PHP yang **WAJIB** diaktifkan

-   `openssl`
-   `pdo` dan `pdo_mysql` (atau `pdo_pgsql` untuk PostgreSQL)
-   `mbstring`
-   `fileinfo`
-   `tokenizer`
-   `xml`
-   `ctype`
-   `json`

### 💡 Ekstensi yang **direkomendasikan** (sesuai fitur)

-   `gd` atau `imagick` (manipulasi gambar)
-   `curl`
-   `zip`
-   `intl` (lokalisasi)
-   `exif` (detail foto)
-   `bcmath` (beberapa paket membutuhkan)
-   `sockets` / `redis` jika menggunakan queue/cache eksternal
-   `opcache` (aktifkan di production untuk performa)

## 🚀 Cara Menjalankan (Langkah demi langkah)

1. Clone repo ke folder web server (mis. `c:\xampp\htdocs`) atau jalankan di folder kerja:

```bash
git clone <repo-url> si_karyawan
cd si_karyawan
```

2. Install dependensi PHP dan Node:

```bash
composer install
npm install
```

3. Salin file environment dan atur konfigurasi database:

```bash
copy .env.example .env   # (Windows) atau cp .env.example .env
```

-   Pastikan nilai DB di `.env`:

```env
DB_DATABASE=absensi
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

4. Buat key aplikasi dan link storage:

```bash
php artisan key:generate
php artisan storage:link
```

5. Pilih salah satu cara untuk mengisi data demo ke database (ada 3 opsi):

-   **Dengan seeder (direkomendasikan):**

```bash
php artisan migrate:fresh --seed
```

-   **Import file SQL (jika mau pakai data yang disediakan):**

    -   Buka phpMyAdmin → pilih database `absensi` → Import → pilih `absensi.sql`.
    -   Atau via CLI:

```bash
mysql -u root -p absensi < absensi.sql
```

-   **Dengan Eloquent ORM (manual/script):**

    -   Gunakan seeder/command yang tersedia atau jalankan script Eloquent untuk mengisi data sesuai kebutuhan (mis. gunakan `php artisan tinker` atau Seeder khusus jika disediakan).

6. Build assets (opsional untuk development):

```bash
npm run dev
# atau untuk production
npm run build
```

7. Jalankan aplikasi:

```bash
php artisan serve
# atau akses via XAMPP/Apache: http://localhost/si_karyawan/public
```

Akses aplikasi di http://127.0.0.1:8000 (jika pakai `php artisan serve`) atau sesuai setup XAMPP.

---

## 🔐 Akun Demo (untuk testing)

**Admin:**

-   Email: `puspitasari@gmail.com`
-   Password: `123`

-   Email: `admin@gmail.com`
-   Password: `pw111018`

**Karyawan (contoh):**

-   Email: `anwar123@mail.com`
-   Password: `123456`

**Akun lainnya (sesuai seeder)**

-   Role: Perawat s/d Petugas Kebersihan
-   Password untuk semua akun karyawan ini: `petugas123`

> Pastikan Anda memilih metode pengisian data yang sesuai agar akun di atas ada di database (seeder atau import SQL).

---

## ⚠️ Tips & Troubleshooting

-   Jika migrasi gagal karena koneksi DB, cek kredensial di `.env` dan pastikan database `absensi` sudah dibuat.
-   Izin folder `storage`/`bootstrap/cache` harus dapat ditulis.
-   Bila assets tidak muncul, jalankan `npm run dev` dan clear cache browser.
-   Untuk masalah email/dev mail, periksa konfigurasi di `config/mail.php` dan variabel `.env` terkait.

---

## ✨ Penutup

Terima kasih sudah mencoba proyek ini! Jika butuh bantuan lebih lanjut (contoh: menambahkan akun demo lain, menulis seeder tambahan, atau men-setup di server), buka issue atau hubungi pemilik proyek.

---

**Selamat mencoba!** ✅
