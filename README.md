# Sistem Manajemen Blog (CMS)

Aplikasi ini adalah Sistem Manajemen Blog berbasis Laravel yang dibangun untuk memenuhi Ujian Akhir Semester Pemrograman Web. Aplikasi ini memungkinkan pengelolaan artikel, kategori, dan penulis dengan antarmuka yang modern dan responsif.

## Identitas Mahasiswa

- **Nama:** Ahmad Naqib Asy-Syibly
- **NIM:** 240605110256

## Fitur Utama
- Halaman Publik untuk membaca artikel dengan dukungan pencarian dan filter kategori.
- Dashboard Admin (CMS) untuk mengelola data artikel, kategori, dan penulis.
- Autentikasi Pengguna yang aman.
- Antarmuka pengguna modern dengan efek *glassmorphism* dan animasi interaktif.

## Langkah-langkah Menjalankan Aplikasi Secara Lokal

1. **Clone repositori**
   ```bash
   git clone <URL_REPOSITORY>
   cd aplikasi-blog-uas
   ```

2. **Install dependensi PHP dan Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env` dan atur konfigurasi database Anda.
   ```bash
   cp .env.example .env
   ```
   Jangan lupa atur `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi dan Seeder (Opsional)**
   ```bash
   php artisan migrate --seed
   ```

6. **Tautkan Storage**
   Langkah ini penting agar foto atau gambar artikel dapat ditampilkan dengan benar.
   ```bash
   php artisan storage:link
   ```

7. **Jalankan Server Development**
   Jalankan kedua perintah ini di terminal yang terpisah:
   ```bash
   php artisan serve
   ```
   ```bash
   npm run dev
   ```

8. **Akses Aplikasi**
   Buka browser dan navigasikan ke: `http://localhost:8000`

## Demonstrasi Video
[Tautan Video Demo YouTube](https://youtu.be/R2370dB7rs8)
