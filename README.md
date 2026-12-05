# Rental PS
 
> Tugas Rancang — Pemrograman Web E
 
## Anggota kelompok
 
| No | Nama | NIM |
|---|---|---|
| 1 | Christmazza Emanuelliem Marwita | 672025026 |
| 2 | Robben Kumara Noegraha | 672025065 |

 
## Deskripsi singkat
 
Aplikasi web untuk menyewa ruangan PlayStation per jam. Pelanggan bisa melihat ruangan yang tersedia dan melakukan booking secara online. Kasir (admin) mengelola ruangan dan transaksi. Dibangun dengan PHP native (pola MVC sederhana) dan MySQL.

## Fitur
 
**Pengunjung**
- Halaman utama berisi layanan, tarif, dan daftar ruangan.
- Filter ruangan: Semua, PS4, PS5, dan Tersedia.
- Daftar akun dan login lewat dialog.
 
**Pelanggan (`user`)**
- Melihat ruangan beserta status dan jam yang sudah terisi.
- Booking ruangan. Total biaya dihitung otomatis dari durasi dan harga per jam.
- Melihat riwayat booking dan membatalkan booking yang masih berstatus *dipesan*.
 
**Kasir (`admin`)**
- Dashboard ringkasan: pendapatan (lunas), jumlah ruangan, ruangan tersedia, transaksi, dan booking yang menunggu.
- Kelola ruangan: tambah, edit, dan hapus.
- Kelola transaksi: tambah (kasir), edit, tandai lunas, batalkan, dan hapus.

 ## Teknologi
 
- PHP 8+ dengan PDO
- MySQL / MariaDB
- HTML, CSS, dan JavaScript tanpa framework maupun dependensi build
- Font [Archivo](https://fonts.google.com/specimen/Archivo) dan [Instrument Sans](https://fonts.google.com/specimen/Instrument+Sans) dari Google Fonts

  ## Cara install lokal
 
Kebutuhan: XAMPP (atau Laragon/WAMP) dengan PHP 8+ dan MySQL/MariaDB, serta Git (opsional).
 
1. **Ambil proyek.**
   ```bash
   git clone https://github.com/bbnmieayam/Rental-PS.git
   ```
   Lalu pindahkan foldernya ke `htdocs` (XAMPP), atau ekstrak ZIP ke sana.
2. **Jalankan Apache dan MySQL** dari XAMPP Control Panel.
3. **Buat database** bernama `rentalps_db` lewat phpMyAdmin (`http://localhost/phpmyadmin`), dengan collation `utf8mb4_unicode_ci`.
4. **Impor data**, pilih database `rentalps_db`, lalu tab *Import* `database/rentalps_db.sql`
5. **Cek koneksi** di `config/database.php`. Bawaannya:
```php
$server        = "localhost";
$nama_database = "rentalps_db";
$nama_pengguna = "root";
$kata_sandi    = "";
```
  - Ubah jika MySQL Anda memakai kata sandi.
6. **Buka** `http://localhost/Rental-PS/`.

## Penggunaan Role User dan Admin

> Admin yang tersedia di db

| Peran | Nama pengguna | Kata sandi | Bisa melakukan |
|---|---|---|---|
| Admin | `Kasir Andi` | `manusiaandi` | Dashboard, kelola ruangan, kelola transaksi |
| Admin | `Kasir Yanto` | `manusiayanto` | Dashboard, kelola ruangan, kelola transaksi |
| Admin | `Kasir Siregar` | `manusiasiregar` | Dashboard, kelola ruangan, kelola transaksi |

> Untuk User bisa daftar akun pada web lalu login, Contoh:

| Peran | Nama pengguna | Kata sandi | Bisa melakukan |
|---|---|---|---|
| User | `Agus` | `user123` | Lihat ruangan, booking, riwayat, batalkan booking |
