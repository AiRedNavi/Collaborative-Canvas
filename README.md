# GDocsLike - Real-Time Collaborative Notepad Application

Aplikasi editor dokumen (notepad) berbasis web yang memungkinkan pengguna untuk membuat, mengedit, dan berkolaborasi secara langsung (*real-time*) menggunakan kode undangan unik 6 digit. Aplikasi ini dibangun menggunakan framework **Laravel 13**, **Livewire**

---

## 🚀 Fitur Utama
* **Autentikasi Pengguna:** Sistem *Login* & *Register* aman bawaan Laravel Breeze.
* **Manajemen Notepad:** Membuat, melihat daftar dokumen, dan menghapus notepad (hanya pemilik asli yang berhak menghapus).
* **Kolaborasi Real-Time:** Bergabung ke dokumen pengguna lain menggunakan kode undangan 6 digit.
* **Sinkronisasi Instan:** Kolaborator dapat membaca dan menulis dokumen secara bersamaan dengan state yang tersinkronisasi berkat Livewire.
* **Desain Responsif:** Tampilan dashboard menggunakan grid modern berbasis Tailwind CSS dengan penanda badge status kepemilikan dokumen.

---

## 🛠️ Prasyarat Sistem (*Prerequisites*)
Sebelum menjalankan aplikasi ini di komputer lokal, pastikan Anda telah menginstal:
1.  **Laragon** (Sangat direkomendasikan, pastikan PHP diatur ke versi **8.3** atau lebih baru).
2.  **Composer** (Untuk mengelola dependency PHP/Laravel).
3.  **Node.js & NPM** (Untuk kompilasi aset frontend/Tailwind CSS).
4.  **Git** (Untuk version control ke GitHub).

---

## 💻 Langkah Instalasi Secara Lokal (*Local Setup*)

Ikuti langkah-langkah berikut untuk menjalankan proyek di lingkungan lokal Anda:

### 1. Clone Repositori
Buka terminal (atau Git Bash) di dalam direktori `laragon/www/`, lalu jalankan perintah:
```bash
git clone [https://github.com/username_anda/nama_repositori.git](https://github.com/username_anda/nama_repositori.git) gdocslike
cd gdocslike

```

### 2. Install Dependency PHP

Jalankan Composer untuk mengunduh semua package Laravel yang dibutuhkan oleh sistem backend:

```bash
composer install

```

### 3. Install Dependency Frontend

Unduh package Node.js untuk aset Tailwind CSS dan jalankan server kompilasi frontend:

```bash
npm install
npm run dev

```

*Catatan: Biarkan jendela terminal `npm run dev` tetap terbuka dan berjalan selama Anda mengoperasikan aplikasi.*

### 4. Atur File Konfigurasi Lingkungan (`.env`)

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env

```

Buka file `.env` yang baru dibuat menggunakan kode editor (VS Code), lalu sesuaikan bagian konfigurasi database MySQL Laragon Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gdocslike
DB_USERNAME=root
DB_PASSWORD=

```

### 5. Generate Application Key

Buat key enkripsi unik untuk mengamankan session aplikasi Anda:

```bash
php artisan key:generate

```

### 6. Jalankan Database Migration

Buat database baru bernama `gdocslike` di MySQL Anda (bisa melalui HeidiSQL bawaan Laragon atau phpMyAdmin). Setelah database kosong dibuat, jalankan perintah migrasi tabel struktur database berikut:

```bash
php artisan migrate

```

---

## 📖 Tata Cara Pengoperasian Aplikasi

Setelah semua langkah instalasi selesai, ikuti panduan praktis berikut untuk mengoperasikan fitur-fitur pada aplikasi web:

### 1. Mengakses Aplikasi via Virtual Host Laragon

* Pastikan aplikasi Laragon Anda dalam posisi **Start All**.
* Buka browser Anda dan akses alamat lokal otomatis: **`http://gdocslike.test`**

### 2. Membuat Akun Pertama (Pemilik Dokumen)

* Klik menu **Register** di pojok kanan atas, lalu daftarkan akun baru (Misal: **Akun Kesatu**).
* Setelah berhasil masuk, Anda akan langsung diarahkan ke halaman **My Notepads**.
* Pada kotak **"Buat Notepad Baru"**, masukkan judul dokumen yang diinginkan, lalu klik tombol **Buat**.
* Sistem akan mengarahkan Anda langsung masuk ke halaman **Editor Notepad Livewire**.

### 3. Menyalin Kode Undangan Kolaborasi

* Di halaman editor notepad milik Akun Kesatu, Anda akan melihat baris **"Kode Undangan Kolaborasi"** diikuti dengan kode unik 6 digit (Contoh: `🔑 AX79W1`).
* Jika Anda mengklik teks kode unik tersebut, teks akan otomatis berubah menjadi **`✔ Tersalin!`** berlatar hijau, menandakan kode 6 digit sukses disalin ke clipboard komputer Anda.

### 4. Menguji Kolaborasi dengan Akun Kedua

Untuk menguji fitur kolaborasi secara *real-time* di dalam satu komputer/laptop:

* Buka jendela **Incognito Window (Mode Penyamaran)** pada browser Anda (atau gunakan browser sekunder lain seperti Microsoft Edge).
* Akses kembali url **`http://gdocslike.test`**.
* Silakan daftarkan akun baru lagi (**Register**) sebagai pengguna kolaborator (Misal: **Akun Kedua**).
* Pada halaman utama Akun Kedua, cari panel kotak bertuliskan **"Gabung Kolaborasi Notepad"**.
* Tempel (*paste*) atau ketik kode 6 digit yang sudah disalin dari Akun Kesatu tadi ke dalam kolom input, lalu klik tombol **Gabung**.
* Sistem akan menampilkan notifikasi hijau: **"Berhasil bergabung! Notepad sekarang ada di daftar Anda."**

### 5. Mengedit Dokumen Bersama (*Real-Time*)

* Dokumen milik Akun Kesatu sekarang akan otomatis muncul di daftar notepad Akun Kedua lengkap dengan badge penanda visual khusus bertuliskan **`👥 Kolaborasi`**.
* Klik tombol **Buka Editor →** pada notepad kolaborasi tersebut di sisi Akun Kedua.
* Sekarang, silakan ketik teks apa saja di dalam area text editor Akun Kedua ataupun Akun Kesatu. Perubahan tulisan, karakter, dan isi konten akan langsung tersinkronisasi secara otomatis dan instan di kedua layar tanpa perlu me-refresh halaman!

---

## 🧹 Perintah Pemeliharaan Cache (*Useful Commands*)

Jika Anda melakukan perubahan struktural pada file kode program (`routes`, `controller`, atau file `blade.php`) dan mendapati perubahan tersebut tidak langsung diterapkan di browser, jalankan perintah pembersihan ini di terminal:

```bash
php artisan optimize:clear

```

Perintah ini akan otomatis menyapu bersih cache konfigurasi, rute (*routes cache*), dan kompilasi tampilan (*view cache*) agar sistem membaca file terbaru.

---

*Dibuat dengan 💻 dan Semangat Coding Tinggi demi Menjadi Programmer Hebat di Masa Depan.*

```

Silakan langsung blok semua isi di dalam kotak abu-abu di atas, buka file `README.md` kamu, timpa semuanya, lalu simpan. Proyekmu di GitHub dijamin langsung terlihat profesional sekaligus informatif!

```
