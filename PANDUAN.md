# Panduan Instalasi - Kasir Sederhana (Laravel 12)

## Yang harus sudah terpasang
- XAMPP dengan PHP 8.2 atau lebih baru (Apache + MySQL)
- Composer (https://getcomposer.org)
- Git (untuk upload ke GitHub)
- Koneksi internet (Bootstrap dimuat dari CDN)

## Langkah
1. Buka XAMPP, Start **Apache** dan **MySQL**.
2. Buka http://localhost/phpmyadmin, buat database baru bernama `db_kasir`.
3. Buka terminal (CMD/PowerShell) di folder tempat kamu menyimpan proyek, lalu:
   ```
   composer create-project laravel/laravel kasir-sederhana
   cd kasir-sederhana
   ```
4. Buka file `.env` di folder proyek, ubah bagian ini:
   ```
   APP_TIMEZONE=Asia/Jakarta
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_kasir
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   (hapus tanda `#` di depan baris DB_ jika ada; kalau APP_TIMEZONE belum ada, tambahkan)
5. Ekstrak file zip ini, lalu copy isi foldernya (`app`, `database`, `resources`, `routes`) ke folder `kasir-sederhana`. Pilih **Replace / Timpa** jika ditanya.
6. Jalankan migrasi dan data contoh:
   ```
   php artisan migrate:fresh --seed
   ```
7. Jalankan aplikasi:
   ```
   php artisan serve
   ```
   Buka http://127.0.0.1:8000

## Fitur
- Dashboard: omzet hari ini, jumlah transaksi, stok menipis
- Data Barang: tambah, ubah, hapus (input barang)
- Kasir: transaksi pembelian, stok otomatis berkurang
- Struk: cetak struk sederhana
- Laporan Harian: filter tanggal, total omzet, bisa dicetak

## Bahan untuk file Word (remidi)
Screenshot: (1) Dashboard, (2) Data Barang, (3) Kasir saat transaksi, (4) Struk, (5) Laporan Harian,
(6) phpMyAdmin tabel `products`, `transactions`, `transaction_items` (tab Struktur dan Telusuri).
Tempel di Word beserta link GitHub.

## Upload ke GitHub
1. Buat repository baru di github.com (nama: `kasir-sederhana`, tanpa README).
2. Di folder proyek:
   ```
   git init
   git add .
   git commit -m "Kasir sederhana Laravel 12"
   git branch -M main
   git remote add origin https://github.com/USERNAME/kasir-sederhana.git
   git push -u origin main
   ```
3. Susun folder Drive: `[Nama Siswa]/REMIDI SMT GANJIL/` lalu isi dengan file Word.
   Batas kumpul: Senin, 7 Desember 2026.
