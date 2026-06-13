# Panduan Hosting SIRUKUN di InfinityFree

Guna memudahkan proses hosting aplikasi **SIRUKUN** di shared hosting gratis seperti **InfinityFree** (yang tidak memiliki akses SSH Terminal), kami telah menyiapkan dua buah file konfigurasi khusus:
1. **`.htaccess` (Root)**: Mengarahkan seluruh traffic domain utama secara otomatis ke folder `public/` Laravel.
2. **`public/install.php`**: Installer web otomatis untuk migrasi database, seeder data awal, dan pembuatan link storage folder.

---

## Langkah-Langkah Deploy ke InfinityFree

### 1. Persiapan Database & File
1. Login ke akun **InfinityFree** Anda dan buka **Control Panel**.
2. Masuk ke menu **MySQL Databases** dan buat database baru (misalnya: `epizy_xxx_simka`).
3. Cari informasi kredensial database Anda (DB Host, DB Name, DB User, DB Password) di halaman tersebut.
4. Buka file **`.env`** di folder project Anda dan isi informasi database tersebut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=sqlxxx.infinityfree.com  # Sesuaikan dengan Host dari panel
   DB_PORT=3306
   DB_DATABASE=epizy_xxx_simka      # Sesuaikan dengan Nama database baru Anda
   DB_USERNAME=epizy_xxx            # Sesuaikan dengan Username database Anda
   DB_PASSWORD=your_mysql_password  # Sesuaikan dengan Password database Anda
   ```

### 2. Upload File Project
1. Sambungkan FTP Client Anda (seperti FileZilla) menggunakan kredensial FTP akun InfinityFree Anda.
2. Upload **seluruh isi folder project SIRUKUN** ke dalam folder **`htdocs`** di server hosting Anda.
   *(Pastikan file `.htaccess` di root project dan file `public/install.php` ikut terupload).*

### 3. Jalankan Database & Storage Link (Installer Web)
1. Setelah semua file selesai terupload, buka browser Anda dan kunjungi halaman:
   ```text
   http://nama-domain-anda.epizy.com/install.php
   ```
2. Klik tombol **Mulai Instalasi Database & Storage**.
3. Sistem akan otomatis melakukan:
   - Migrasi seluruh tabel database (`migrate`).
   - Seeding data master awal (`db:seed`).
   - Pembuatan symlink storage folder (`storage:link`).
4. Setelah instalasi selesai dan berhasil, **WAJIB menghapus file `public/install.php`** dari server Anda via File Manager / FTP demi alasan keamanan sistem.

### 4. Selesai
Buka domain utama Anda di browser. Sistem SIRUKUN sekarang telah berjalan di internet secara live!
