# Lab10Web - PHP OOP dan Framework Modular

## Deskripsi
Aplikasi PHP berbasis OOP dengan struktur modular. Memuat class library (Form dan Database), front controller dengan routing whitelist, template bersama, dan CRUD artikel.

## Kebutuhan
- PHP 8.x dan Apache (XAMPP/Laragon) dengan mod_rewrite aktif
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL.
3. Pastikan `AllowOverride All` pada `httpd.conf` untuk folder htdocs, lalu restart Apache.

## Konfigurasi Database
1. Buka phpMyAdmin, tab SQL, jalankan isi `database.sql`.
2. Sesuaikan `config.php` bila username atau password MySQL berbeda.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php
├── database.sql
├── mobil.php, mahasiswa.php
├── form_input.php, terima.php
├── tes_koneksi.php, latihan3.php, tambah_user.php
├── class/        Form.php, Database.php
├── module/artikel/   index.php, tambah.php, ubah.php
└── template/     header.php, sidebar.php, footer.php
```

## Daftar Route
| URL | Fungsi |
|-----|--------|
| /lab10_php_oop/artikel/index | Daftar artikel dan hapus |
| /lab10_php_oop/artikel/tambah | Form tambah artikel |
| /lab10_php_oop/artikel/ubah?id=1 | Form ubah artikel |
| Selain di atas | Halaman 404 |

## Langkah Pengujian
1. Buka `artikel/tambah`, isi judul dan isi, simpan.
2. Buka `artikel/index`, artikel baru harus tampil.
3. Klik Ubah, ganti isi, simpan; klik Hapus dan konfirmasi.
4. Buka `/lab10_php_oop/admin/rahasia`, harus tampil 404.
5. Uji input dengan tanda kutip (misalnya O'Brien) untuk memastikan prepared statement bekerja.

## Kendala dan Solusi
(Isi sesuai pengalamanmu, misalnya: .htaccess tidak terbaca karena AllowOverride None, diatasi dengan mengubahnya menjadi All.)
