# SISTEM INFORMASI MANAJEMEN MAKAN BERGIZI GRATIS (MBG)

**Aplikasi Berbasis Web Menggunakan Framework Laravel 12 dan Database MySQL**

---

## 1. Informasi Proyek

| Keterangan | Detail |
|---|---|
| Nama Proyek | Sistem Informasi Manajemen MBG |
| Bidang | Sistem Informasi |
| Jenis Aplikasi | Website |
| Framework | Laravel 12 |
| Bahasa Pemrograman | PHP 8.2 |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript, Bootstrap 5 |
| Web Server Lokal | XAMPP |

## 2. Deskripsi Proyek

Sistem Informasi Manajemen Makan Bergizi Gratis (MBG) merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan data dan informasi dalam pelaksanaan Program Makan Bergizi Gratis.

Aplikasi ini dirancang untuk mempermudah proses pencatatan, pengelolaan, pemantauan, dan penyajian informasi terkait sekolah, penerima manfaat, menu makanan, jadwal distribusi, penyaluran, laporan, serta dokumentasi kegiatan.

Dengan adanya sistem ini, pengelolaan informasi diharapkan menjadi lebih terstruktur, efektif, dan mudah diakses.

## 3. Latar Belakang

Program Makan Bergizi Gratis membutuhkan pengelolaan informasi yang terorganisasi agar data pelaksanaan program dapat dicatat dan dipantau dengan baik.

Pengelolaan data secara manual berpotensi menyebabkan kesulitan dalam pencarian informasi, pencatatan data, dan penyusunan laporan.

Oleh karena itu, dikembangkan Sistem Informasi Manajemen MBG berbasis web sebagai sarana untuk membantu pengelolaan administrasi dan informasi program secara terkomputerisasi.

## 4. Tujuan Pengembangan

Tujuan pengembangan aplikasi ini adalah:

1. Membantu pengelolaan data sekolah.
2. Mempermudah pencatatan data penerima manfaat.
3. Mengelola informasi menu makanan.
4. Mengatur jadwal distribusi makanan.
5. Mencatat data penyaluran makanan.
6. Menyediakan informasi laporan pelaksanaan program.
7. Menyimpan dokumentasi kegiatan MBG.
8. Mempermudah administrator dalam mengelola informasi melalui satu sistem.

## 5. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| Laravel 12 | Framework pengembangan aplikasi backend |
| PHP 8.2 | Bahasa pemrograman sisi server |
| MySQL | Pengelolaan database |
| HTML | Membuat struktur halaman web |
| CSS | Mengatur tampilan website |
| JavaScript | Menambahkan interaksi pada halaman |
| Bootstrap 5 | Membantu desain antarmuka responsif |
| XAMPP | Menjalankan server lokal |
| Git dan GitHub | Pengelolaan versi dan penyimpanan kode proyek |

## 6. Fitur dan Modul Aplikasi

### 6.1 Dashboard
Menampilkan ringkasan informasi dan statistik data dalam sistem, sehingga administrator dapat melihat gambaran umum pengelolaan program MBG.

### 6.2 Data Sekolah
Digunakan untuk mengelola informasi sekolah yang berkaitan dengan pelaksanaan program MBG.

### 6.3 Data Penerima
Digunakan untuk mencatat dan mengelola informasi penerima manfaat program MBG.

### 6.4 Menu Makanan
Digunakan untuk mengelola informasi menu makanan yang disiapkan dalam pelaksanaan program.

### 6.5 Jadwal Distribusi
Digunakan untuk mengelola jadwal pendistribusian makanan kepada sekolah.

### 6.6 Penyaluran
Digunakan untuk mencatat dan memantau informasi penyaluran makanan.

### 6.7 Laporan
Menyediakan informasi laporan berdasarkan data yang dikelola dalam sistem.

### 6.8 Dokumentasi
Digunakan untuk menyimpan dan menampilkan dokumentasi kegiatan pelaksanaan program MBG berupa media dokumentasi.

### 6.9 Manajemen Sistem
Menyediakan bagian pengelolaan sistem untuk membantu administrator mengatur dan memantau data aplikasi.

## 7. Hak Akses Pengguna

Aplikasi menyediakan halaman pengelolaan administrator yang dilindungi melalui proses autentikasi.

- **Administrator:** melakukan login dan mengelola data serta informasi yang tersedia pada modul administrasi.
- **Pengunjung:** mengakses informasi yang ditampilkan pada halaman website publik tanpa harus masuk ke halaman administrator.

## 8. Struktur Database

Aplikasi menggunakan MySQL untuk menyimpan data. Beberapa tabel utama yang digunakan meliputi:

| No. | Nama Tabel | Fungsi |
|---|---|---|
| 1 | users | Menyimpan data akun pengguna |
| 2 | sekolahs | Menyimpan data sekolah |
| 3 | penerimas | Menyimpan data penerima manfaat |
| 4 | menu_makanans | Menyimpan data menu makanan |
| 5 | jadwal_distribusis | Menyimpan jadwal distribusi |
| 6 | penyalurans | Menyimpan data penyaluran |
| 7 | dokumentasis | Menyimpan data dokumentasi |

## 9. Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- Sistem operasi Windows atau sistem operasi lain yang mendukung Laravel.
- PHP versi 8.2 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL.
- XAMPP atau web server yang mendukung PHP dan MySQL.
- Browser seperti Google Chrome atau Mozilla Firefox.

## 10. Cara Instalasi dan Menjalankan Aplikasi

### Langkah 1. Mengunduh Repository

Buka terminal atau Command Prompt, kemudian jalankan:

```bash
git clone https://github.com/fitrahululfa21072006-cpu/Sistem-Informasi-MBG.git
```

### Langkah 2. Masuk ke Folder Proyek

```bash
cd Sistem-Informasi-MBG
```

### Langkah 3. Menginstal Dependensi Laravel

```bash
composer install
```

### Langkah 4. Menginstal Dependensi Frontend

```bash
npm install
```

### Langkah 5. Membuat File Konfigurasi

```bash
copy .env.example .env
```

### Langkah 6. Membuat Application Key

```bash
php artisan key:generate
```

### Langkah 7. Mengatur Database

1. Jalankan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin.
3. Buat database dengan nama `sistem_mbg`.
4. Sesuaikan konfigurasi database pada file `.env`.

Contoh konfigurasi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_mbg
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 8. Menyiapkan Aplikasi

```bash
php artisan optimize:clear
php artisan storage:link
```

### Langkah 9. Menjalankan Aplikasi

```bash
php artisan serve
```

Kemudian buka browser dan akses:

```text
http://127.0.0.1:8000
```

**Catatan:** Database harus sudah disiapkan menggunakan struktur dan data proyek yang sesuai sebelum aplikasi dijalankan. Akun administrator juga harus disiapkan terlebih dahulu.

## 11. Struktur Folder Proyek

Berikut beberapa folder utama dalam aplikasi Laravel:

| Folder | Keterangan |
|---|---|
| app/Models | Menyimpan model aplikasi |
| app/Http/Controllers | Menyimpan controller |
| database/migrations | Menyimpan file migrasi database |
| database/seeders | Menyimpan seeder database |
| public | Menyimpan aset publik |
| resources/views | Menyimpan tampilan halaman |
| resources/css | Menyimpan file CSS |
| resources/js | Menyimpan file JavaScript |
| routes | Menyimpan konfigurasi rute aplikasi |
| storage | Menyimpan file dan data pendukung aplikasi |

## 12. Pengujian Sistem

Pengujian dilakukan untuk memastikan fitur aplikasi berjalan sesuai dengan kebutuhan.

Beberapa bagian yang menjadi fokus pengujian meliputi:

1. Halaman website publik.
2. Proses login administrator.
3. Pengelolaan data sekolah.
4. Pengelolaan data penerima.
5. Pengelolaan menu makanan.
6. Pengelolaan jadwal distribusi.
7. Pengelolaan penyaluran.
8. Pengelolaan laporan.
9. Pengelolaan dokumentasi.
10. Manajemen sistem.

## 13. Anggota Kelompok

Proyek ini dikembangkan secara berkelompok dengan anggota:

| No. | Nama Anggota |
|---|---|
| 1 | Fitrahul Ulfa |
| 2 | Keisya Nazifa |
| 3 | Noor Qurratul Aina |
| 4 | Safira |

## 14. Pengelolaan Kode Sumber

Proyek ini menggunakan Git dan GitHub untuk menyimpan kode sumber, mengelola perubahan, serta mendokumentasikan kontribusi anggota kelompok.

**Repository GitHub:**

https://github.com/fitrahululfa21072006-cpu/Sistem-Informasi-MBG

## 15. Penutup

Sistem Informasi Manajemen MBG diharapkan dapat membantu pengelolaan administrasi dan informasi Program Makan Bergizi Gratis secara lebih terstruktur dan terkomputerisasi.

Pengembangan aplikasi ini juga menjadi sarana penerapan pengetahuan mengenai pemrograman web, framework Laravel, pengelolaan database MySQL, serta kolaborasi pengembangan perangkat lunak menggunakan GitHub.

---

**Sistem Informasi Manajemen MBG**  
*Dikembangkan sebagai Tugas Proyek Perangkat Lunak menggunakan Framework Laravel 12.*
