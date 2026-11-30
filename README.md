# Lab10Web: PHP OOP dan Framework Modular

Laporan dokumentasi Praktikum 10 mata kuliah Pemrograman Web.

| | |
|---|---|
| Nama | Azizah Rachmatania |
| NIM | 312510159 |
| Mata kuliah | Pemrograman Web |
| Praktikum | 10 - PHP OOP dan Framework Modular |

## Daftar Isi

1. [Deskripsi Project](#1-deskripsi-project)
2. [Kebutuhan Perangkat](#2-kebutuhan-perangkat)
3. [Instalasi dan Konfigurasi](#3-instalasi-dan-konfigurasi)
4. [Struktur Folder](#4-struktur-folder)
5. [Alur Kerja Aplikasi](#5-alur-kerja-aplikasi)
6. [Tahap 1: Class dan Object](#6-tahap-1-class-dan-object)
7. [Tahap 2: Class Form Dinamis](#7-tahap-2-class-form-dinamis)
8. [Tahap 3: Class Database](#8-tahap-3-class-database)
9. [Tahap 4: Integrasi Form dan Database](#9-tahap-4-integrasi-form-dan-database)
10. [Tahap 5: Kerangka Modular, Template, Router, dan .htaccess](#10-tahap-5-kerangka-modular-template-router-dan-htaccess)
11. [Tahap 6: CRUD Artikel](#11-tahap-6-crud-artikel)
12. [Pengujian Routing dan Halaman 404](#12-pengujian-routing-dan-halaman-404)
13. [Kendala dan Solusi](#13-kendala-dan-solusi)
14. [Kesimpulan](#14-kesimpulan)

---

## 1. Deskripsi Project

Project ini adalah aplikasi PHP berbasis OOP yang disusun secara modular. Isinya dibangun bertahap, mulai dari class dan object sederhana (`Mobil`, `Mahasiswa`), class library `Form` dan `Database`, sampai kerangka aplikasi dengan front controller, router, template bersama, dan CRUD artikel.

Hal yang dipraktikkan:

- membuat class, object, property, method, constructor, dan visibility
- membuat class library yang bisa dipakai ulang (`Form` dan `Database`)
- menyimpan data lewat prepared statement agar aman dari SQL injection
- memisahkan kode ke folder `class`, `module`, dan `template`
- membuat front controller (`index.php`) dengan routing whitelist dan halaman 404
- membuat URL bersih lewat `.htaccess` (URL rewrite)

## 2. Kebutuhan Perangkat

- XAMPP (Apache, PHP 8.x, MySQL/MariaDB) atau Laragon
- Modul `mod_rewrite` Apache aktif
- Browser dan Visual Studio Code
- Git dan akun GitHub

## 3. Instalasi dan Konfigurasi

1. Salin folder project ke docroot, misalnya `C:\xampp\htdocs\lab10_php_oop`.
2. Nyalakan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, masuk ke tab **SQL**, lalu jalankan isi `database.sql`. Skrip ini membuat database `latihan_oop` beserta tabel `users` dan `artikel`.
4. Sesuaikan `config.php` kalau username atau password MySQL berbeda. Pengaturan bawaan XAMPP: user `root`, password kosong.
5. Agar URL bersih (tanpa `index.php`) berfungsi, buka `httpd.conf` lalu pastikan:
   - baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diawali tanda `#`
   - pada `<Directory "C:/xampp/htdocs">` nilainya `AllowOverride All`
6. Restart Apache, lalu buka `http://localhost/lab10_php_oop/artikel/index`.

`config.php`:

```php
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
?>
```

## 4. Struktur Folder

![Gambar 17. Struktur folder project di VS Code](Dokumentasi/Screenshot%202026-11-30%20150707.png)

*Gambar 17. Struktur folder project di VS Code.*

```
lab10_php_oop/
├── .htaccess
├── config.php
├── database.sql
├── index.php
├── mobil.php
├── mahasiswa.php
├── form_input.php
├── terima.php
├── tes_koneksi.php
├── latihan3.php
├── tambah_user.php
├── class/
│   ├── Form.php
│   └── Database.php
├── module/
│   └── artikel/
│       ├── index.php
│       ├── tambah.php
│       └── ubah.php
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

| File / folder | Fungsi |
|---|---|
| `index.php` | Front controller: gerbang utama, membaca URL, memilih route, memuat template dan modul |
| `.htaccess` | Aturan URL rewrite agar alamat tidak perlu memuat `index.php` |
| `config.php` | Konfigurasi koneksi database |
| `class/Form.php` | Class library untuk membuat form HTML secara dinamis |
| `class/Database.php` | Class library untuk koneksi dan operasi data (MySQLi + prepared statement) |
| `module/artikel/` | Halaman fitur artikel: daftar, tambah, ubah |
| `template/` | Layout bersama: header, sidebar, footer |
| `mobil.php`, `mahasiswa.php` | Latihan class dan object |
| `form_input.php`, `terima.php` | Latihan class `Form` dan halaman penerima POST |
| `tes_koneksi.php`, `latihan3.php` | Latihan class `Database` |
| `tambah_user.php` | Integrasi `Form` dan `Database` |
| `database.sql` | Skrip pembuatan database dan tabel |

## 5. Alur Kerja Aplikasi

```
Browser
  |  Request: /lab10_php_oop/artikel/tambah
  v
Apache + .htaccess        (bukan file/folder asli -> diteruskan ke index.php/artikel/tambah)
  |
  v
index.php (Front Controller / Router)
  |-- memuat class library (Database.php, Form.php)
  |-- membaca PATH_INFO dan memecahnya menjadi modul + halaman
  |-- mencocokkan dengan whitelist route
  |-- template/header.php (+ sidebar.php)
  |-- module/artikel/tambah.php
  |       |-- Form.php      (membuat form)
  |       |-- Database.php  (menyimpan data)
  |-- template/footer.php
  v
Response HTML ke browser
```

Kalau route tidak ada di whitelist, router mengirim status 404 dan menampilkan pesan "404 - Modul atau halaman tidak ditemukan" di dalam template yang sama.

---

## 6. Tahap 1: Class dan Object

### Penjelasan

Class adalah cetak biru yang berisi property (data) dan method (perilaku). Object dibuat dari class dengan `new`, dan setiap object menyimpan datanya sendiri. Di tahap ini ada dua latihan:

- **Class `Mobil`** (modul bagian 2.2): property `warna`, `merk`, `harga`, constructor dengan nilai bawaan, method `gantiWarna()` dan `tampilkanInfo()`.
- **Latihan 1, class `Mahasiswa`**: property `nim`, `nama`, `programStudi`, constructor, method `tampilkanData()` dan `ubahProgramStudi()`. Tiga object dibuat dengan data berbeda untuk membuktikan bahwa object bersifat independen.

Semua property dibuat `private`, jadi perubahan data hanya lewat method yang disediakan class.

### Proses

1. Buat file `mobil.php`, isi dengan kode di bawah, lalu buka `http://localhost/lab10_php_oop/mobil.php`.
2. Buat file `mahasiswa.php`, lalu buka `http://localhost/lab10_php_oop/mahasiswa.php`.

`mobil.php`:

```php
<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

echo "<h3>Mobil pertama</h3>";
$mobilA->tampilkanInfo();
$mobilA->gantiWarna("Merah");
echo "<h3>Mobil pertama setelah ganti warna</h3>";
$mobilA->tampilkanInfo();

echo "<h3>Mobil kedua</h3>";
$mobilB->tampilkanInfo();
?>
```

`mahasiswa.php`:

```php
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }
}

$mhs1 = new Mahasiswa("2024001", "Andi", "Teknik Informatika");
$mhs2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$mhs3 = new Mahasiswa("2024003", "Citra", "Teknik Komputer");

echo "<h3>Data awal</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

$mhs1->ubahProgramStudi("Data Science");

echo "<h3>Setelah mengubah program studi Andi saja</h3>";
$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();
?>
```

### Hasil

![Gambar 1. Hasil mobil.php](Dokumentasi/Screenshot%202026-11-30%20131849.png)

*Gambar 1. Hasil `mobil.php`: mobil pertama (BMW, Biru), setelah `gantiWarna("Merah")`, dan mobil kedua (Toyota, Hijau).*

![Gambar 2. Hasil mahasiswa.php](Dokumentasi/Screenshot%202026-11-30%20132156.png)

*Gambar 2. Hasil `mahasiswa.php`: setelah `ubahProgramStudi("Data Science")` dipanggil pada Andi, Budi dan Citra tidak berubah.*

### Kesimpulan

`$mobilA` dan `$mobilB` dibuat dari class yang sama tetapi menyimpan data masing-masing, sehingga mengganti warna mobil pertama tidak mengubah mobil kedua. Hal yang sama terbukti pada `Mahasiswa`: hanya program studi Andi yang berubah, sedangkan Budi dan Citra tetap. Jadi setiap object bersifat independen.

---

## 7. Tahap 2: Class Form Dinamis

### Penjelasan

`Form` adalah class library untuk membuat form HTML dari definisi field, sehingga halaman tidak perlu menulis HTML form berulang. Fungsi utamanya:

| Bagian | Fungsi |
|---|---|
| `__construct($action, $submit)` | Menentukan tujuan form dan teks tombol |
| `addField($name, $label, $type, $options, $attrs)` | Mendaftarkan satu field. Tipe: text, textarea, select, radio, checkbox, password, date. `$attrs` berisi `required` dan `default` |
| `displayForm()` | Mencetak seluruh form sebagai tabel HTML |
| `e($value)` | Escaping HTML (`htmlspecialchars`) agar nilai yang dicetak aman |

Pengembangan Latihan 2: tipe `date` untuk tanggal lahir, atribut `required`, dan nilai `default` untuk select, radio, checkbox, dan textarea. Halaman `terima.php` menerima data POST dan menampilkannya kembali dengan escaping HTML.

### Proses

1. Buat `class/Form.php`.
2. Buat `form_input.php` yang memakai class `Form`.
3. Buat `terima.php` sebagai halaman penerima POST.
4. Buka `http://localhost/lab10_php_oop/form_input.php`, isi form, lalu klik **Simpan Data**.

`class/Form.php`:

```php
<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // $attrs: ["required" => true, "default" => "nilai"]
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => !empty($attrs["required"]),
            "default"  => $attrs["default"] ?? ""
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = $field["required"] ? " required" : "";
            $def  = $field["default"];

            echo '<tr><td><label>' . $this->e($field["label"]);
            if ($field["required"]) echo ' *';
            echo '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($def) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$def) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$def) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $req . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $defs = is_array($def) ? $def : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array($v, $defs) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($def) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($def) . '"' . $req . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
```

`form_input.php`:

```php
<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("terima.php", "Simpan Data");

$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true, "default" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
], ["default" => ["Coding"]]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Cikarang"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
```

`terima.php`:

```php
<?php
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

$hobi = $_POST["hobi"] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title></head>
<body>
<h2>Data yang Diterima</h2>
<table border="1" cellpadding="6">
    <tr><td>Nama</td><td><?= e($_POST["nama"] ?? "") ?></td></tr>
    <tr><td>Email</td><td><?= e($_POST["email"] ?? "") ?></td></tr>
    <tr><td>Tanggal Lahir</td><td><?= e($_POST["tgl_lahir"] ?? "") ?></td></tr>
    <tr><td>Jenis Kelamin</td><td><?= e($_POST["jenis_kelamin"] ?? "") ?></td></tr>
    <tr><td>Agama</td><td><?= e($_POST["agama"] ?? "") ?></td></tr>
    <tr><td>Hobi</td><td><?= e(implode(", ", (array)$hobi)) ?></td></tr>
    <tr><td>Alamat</td><td><?= e($_POST["alamat"] ?? "") ?></td></tr>
</table>
<p><a href="form_input.php">Kembali</a></p>
</body>
</html>
```

### Hasil

*Data pribadi pada tangkapan layar di bagian ini sengaja disamarkan.*

![Gambar 3. Halaman form_input.php](Dokumentasi/Screenshot%202026-11-30%20134225.png)

*Gambar 3. `form_input.php`: semua jenis input tampil (text, password, date, radio, select, checkbox, textarea). Dua hobi dicentang untuk menguji checkbox bernilai banyak.*

![Gambar 4. Halaman terima.php](Dokumentasi/Screenshot%202026-11-30%20134736.png)

*Gambar 4. `terima.php`: data tampil kembali dalam tabel. Hobi tampil sebagai "Membaca, Coding" dan password tidak ditampilkan.*

### Kesimpulan

Satu class `Form` cukup untuk menghasilkan banyak jenis input hanya lewat `addField()`. Checkbox mengirim beberapa nilai sekaligus sebagai array (`name="hobi[]"`) lalu digabung dengan `implode()` saat ditampilkan. Escaping HTML pada `e()` mencegah teks seperti `<b>` dibaca sebagai tag. File `Form.php` hanya berisi deklarasi class, jadi tidak menampilkan halaman apa pun kalau dibuka langsung di browser; halaman yang dibuka adalah `form_input.php`.

---

## 8. Tahap 3: Class Database

### Penjelasan

`Database` mengelola koneksi MySQLi dan operasi data. Konfigurasi koneksi dipisah ke `config.php` supaya pengaturan bisa diganti tanpa mengubah class. Method yang dibuat:

| Method | Fungsi |
|---|---|
| `__construct()` | Membuka koneksi memakai data dari `config.php`, melempar `RuntimeException` kalau gagal |
| `query($sql)` | Menjalankan query langsung |
| `getAllUsers()` | Membaca seluruh data user |
| `insertUser($nama, $email)` | Menambah user (prepared statement) |
| `deleteUser($id)` | Menghapus user (prepared statement) |
| `getAllArtikel()`, `getArtikel($id)`, `insertArtikel()`, `updateArtikel()`, `deleteArtikel()` | Operasi CRUD artikel (dipakai di Tahap 6) |
| `close()` | Menutup koneksi |

### Proses

1. Di phpMyAdmin, tab **SQL**, jalankan:

```sql
CREATE DATABASE latihan_oop;
USE latihan_oop;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);
```

2. Buat `config.php` (lihat bagian 3) dan `class/Database.php`.
3. Buat `tes_koneksi.php`, buka di browser. Harus muncul "Koneksi database berhasil."
4. Buat `latihan3.php` untuk membaca, menambah, dan menghapus user.

`class/Database.php`:

```php
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT id, judul, isi FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function close()
    {
        $this->conn->close();
    }
}
?>
```

`tes_koneksi.php`:

```php
<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
```

`latihan3.php`:

```php
<?php
require_once __DIR__ . '/class/Database.php';

function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "";

        if ($aksi === "tambah") {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email)
                    ? "Data berhasil disimpan."
                    : "Data gagal disimpan (email mungkin sudah terdaftar).";
            }
        } elseif ($aksi === "hapus") {
            $id = (int)($_POST["id"] ?? 0);
            $pesan = $db->deleteUser($id)
                ? "Data berhasil dihapus."
                : "Data gagal dihapus.";
        }
    }

    $users = $db->getAllUsers();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3</title></head>
<body>
<h2>Latihan 3 - Class Database</h2>
<p><strong><?= e($pesan) ?></strong></p>

<h3>Tambah User</h3>
<form method="post">
    <input type="hidden" name="aksi" value="tambah">
    Nama: <input type="text" name="nama" required>
    Email: <input type="text" name="email" required>
    <button type="submit">Simpan</button>
</form>

<h3>Daftar User</h3>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= e($u["id"]) ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
            <form method="post" style="margin:0">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="<?= e($u["id"]) ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
```

### Hasil

![Gambar 5. Query pembuatan database di phpMyAdmin](Dokumentasi/Screenshot%202026-11-30%20135544.png)

*Gambar 5. Menjalankan query pembuatan database `latihan_oop` dan tabel `users` di tab SQL phpMyAdmin.*

![Gambar 6. Tabel users di phpMyAdmin](Dokumentasi/Screenshot%202026-11-30%20135730.png)

*Gambar 6. Database `latihan_oop` berisi tabel `users` (0 baris, karena belum ada data yang dimasukkan).*

<!-- TAMBAHKAN SCREENSHOT: hasil tes_koneksi.php ("Koneksi database berhasil.") dan latihan3.php (tambah + hapus user) -->

### Kesimpulan

Class `Database` memusatkan seluruh urusan koneksi dan query di satu tempat, sehingga halaman lain cukup memanggil method-nya. Input pengguna tidak boleh digabung langsung ke string SQL karena bisa disisipi perintah SQL (SQL injection), misalnya `' OR '1'='1`. Pada prepared statement, struktur query dikirim lebih dulu dan nilainya dikirim terpisah lewat `bind_param`, sehingga input selalu dianggap data, bukan bagian dari perintah SQL.

---

## 9. Tahap 4: Integrasi Form dan Database

### Penjelasan

Pada tahap ini `Form` dan `Database` dipakai bersama. `Form` bertugas menghasilkan elemen input, `Database` bertugas menyimpan data, dan halaman `tambah_user.php` mengatur alurnya: membaca POST, memvalidasi nama dan email, lalu memanggil `insertUser()`. Pesan hasil proses ditampilkan di atas form.

### Proses

1. Buat `tambah_user.php` di root project.
2. Buka `http://localhost/lab10_php_oop/tambah_user.php`, isi nama dan email, klik **Simpan Pengguna**.
3. Coba kirim email yang sama untuk kedua kalinya untuk melihat pesan gagal.

`tambah_user.php`:

```php
<?php
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();
            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan." : "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title></head>
<body>
<h2>Form Input User (OOP)</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->displayForm(); ?>
</body>
</html>
```

### Hasil

*Data pribadi pada tangkapan layar di bagian ini sengaja disamarkan.*

![Gambar 7. Form tambah user](Dokumentasi/Screenshot%202026-11-30%20140306.png)

*Gambar 7. Form input user dibuat oleh class `Form` (field Nama Lengkap dan Email).*

![Gambar 8. Data berhasil disimpan](Dokumentasi/Screenshot%202026-11-30%20141110.png)

*Gambar 8. Pesan "Data berhasil disimpan." setelah `insertUser()` sukses.*

![Gambar 9. Data gagal disimpan](Dokumentasi/Screenshot%202026-11-30%20141127.png)

*Gambar 9. Pesan "Data gagal disimpan." saat email yang sama dikirim lagi. Kolom `email` bersifat `UNIQUE`, sehingga database menolak data ganda.*

### Kesimpulan

Pembagian tugas jadi jelas: `Form` untuk tampilan input, `Database` untuk penyimpanan, dan halaman aplikasi untuk alur request. Validasi dilakukan di sisi server (nama tidak boleh kosong dan email harus valid), dan penolakan email ganda dari database ditangkap sebagai pesan gagal.

---

## 10. Tahap 5: Kerangka Modular, Template, Router, dan .htaccess

### Penjelasan

Project diubah menjadi aplikasi modular. Semua request masuk lewat `index.php`, router menentukan modul dan halaman, lalu template membungkus konten.

- **`.htaccess`**: kalau URL bukan file atau folder asli (`!-f` dan `!-d`), seluruh path diteruskan ke `index.php/<path>`. Dengan begitu URL cukup `/artikel/tambah`.
- **`index.php` (router)**: membaca `PATH_INFO`, memecahnya menjadi segmen modul dan halaman (`artikel` dan `tambah`), lalu mencocokkannya dengan daftar `$routes`. Hanya route yang ada di daftar yang dimuat (whitelist). Route lain menghasilkan 404.
- **`template/`**: `header.php` membuka HTML dan memuat `sidebar.php`, sedangkan `footer.php` menutupnya. Konten modul disisipkan di antara keduanya.
- **`module/artikel/`**: halaman fitur artikel. Folder `module/` hanya tempat file, bukan bagian dari URL.

### Proses

1. Buat folder `module/artikel` dan `template`.
2. Buat file `.htaccess`, `index.php`, dan tiga file template.
3. Buat halaman modul (versi lengkapnya ada di Tahap 6).
4. Buka `http://localhost/lab10_php_oop/index.php/artikel/index` untuk menguji router tanpa `.htaccess`.
5. Buka `http://localhost/lab10_php_oop/artikel/index` untuk menguji URL rewrite.

`.htaccess`:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /lab10_php_oop/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php/$1 [QSA,L]
</IfModule>
```

`index.php`:

```php
<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php"
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
?>
```

`template/header.php`:

```php
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
```

`template/sidebar.php`:

```php
<nav>
    <a href="/lab10_php_oop/artikel/index">Daftar Artikel</a> |
    <a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
</nav>
<hr>
```

`template/footer.php`:

```php
</main>
</div>
<footer><p>Praktikum Pemrograman Web</p></footer>
</body>
</html>
```

### Hasil

![Gambar 10. Router diuji lewat index.php/artikel/index](Dokumentasi/Screenshot%202026-11-30%20144100.png)

*Gambar 10. Router dan template bekerja lewat alamat `index.php/artikel/index`: header, menu, konten modul, dan footer tampil. Tabel masih kosong karena belum ada artikel.*

![Gambar 11. URL bersih tanpa index.php](Dokumentasi/Screenshot%202026-11-30%20145140.png)

*Gambar 11. Alamat `/artikel/index` tanpa `index.php` menampilkan halaman yang sama, artinya `.htaccess` dan `mod_rewrite` sudah bekerja.*

### Kesimpulan

Front controller membuat semua halaman berbagi satu pintu masuk dan satu layout. Whitelist route membatasi file yang boleh dimuat, jadi path dari URL tidak pernah langsung dipakai untuk membentuk nama file. `.htaccess` membuat URL lebih rapi dan mudah dibaca.

---

## 11. Tahap 6: CRUD Artikel

### Penjelasan

Tugas integrasi utama: menerapkan OOP dan struktur modular pada aplikasi CRUD. Modul `artikel` memakai class `Form` untuk membuat form tambah dan ubah, dan class `Database` untuk seluruh operasi data.

| Halaman | Route | Fungsi |
|---|---|---|
| `module/artikel/index.php` | `/artikel/index` | Menampilkan daftar artikel dan tombol hapus (dengan konfirmasi) |
| `module/artikel/tambah.php` | `/artikel/tambah` | Form tambah artikel dengan validasi judul dan isi wajib |
| `module/artikel/ubah.php` | `/artikel/ubah?id=1` | Form ubah artikel, terisi otomatis dengan data lama |

Tabel yang dipakai:

```sql
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL
);
```

### Proses

1. Buat tabel `artikel` (sudah ada di `database.sql`).
2. Tambahkan method CRUD artikel di `class/Database.php` (lihat Tahap 3).
3. Isi tiga halaman modul dengan kode di bawah.
4. Uji: tambah artikel, lihat di daftar, ubah, lalu hapus.

`module/artikel/index.php`:

```php
<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
$pesan = "";
$daftar = [];
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["aksi"] ?? "") === "hapus") {
        $pesan = $db->deleteArtikel((int)($_POST["id"] ?? 0))
            ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
    }
    $daftar = $db->getAllArtikel();
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}
?>
<h2>Daftar Artikel</h2>
<p><strong><?= e($pesan) ?></strong></p>
<a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
<table border="1" cellpadding="6">
    <tr><th>ID</th><th>Judul</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $a): ?>
    <tr>
        <td><?= e($a["id"]) ?></td>
        <td><?= e($a["judul"]) ?></td>
        <td>
            <a href="/lab10_php_oop/artikel/ubah?id=<?= e($a["id"]) ?>">Ubah</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="<?= e($a["id"]) ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
```

`module/artikel/tambah.php`:

```php
<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");
    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi.";
    } else {
        try {
            $db = new Database();
            $pesan = $db->insertArtikel($judul, $isi)
                ? "Artikel berhasil disimpan." : "Artikel gagal disimpan.";
        } catch (Throwable $ex) {
            error_log($ex->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan.";
        }
    }
}
$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], ["required" => true]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true]);
?>
<h2>Tambah Artikel</h2>
<p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php $form->displayForm(); ?>
```

`module/artikel/ubah.php`:

```php
<?php
$id = (int)($_GET["id"] ?? 0);
$pesan = "";
$artikel = null;
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $judul = trim($_POST["judul"] ?? "");
        $isi   = trim($_POST["isi"] ?? "");
        if ($judul === "" || $isi === "") {
            $pesan = "Judul dan isi wajib diisi.";
        } else {
            $pesan = $db->updateArtikel($id, $judul, $isi)
                ? "Artikel berhasil diubah." : "Artikel gagal diubah.";
        }
    }
    $artikel = $db->getArtikel($id);
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    $pesan = "Terjadi kesalahan pada database.";
}

if (!$artikel) {
    echo "<h2>Ubah Artikel</h2><p>Artikel tidak ditemukan.</p>";
    return;
}

$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul", "text", [], ["required" => true, "default" => $artikel["judul"]]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true, "default" => $artikel["isi"]]);
?>
<h2>Ubah Artikel</h2>
<p><strong><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php $form->displayForm(); ?>
```

### Hasil

![Gambar 16. Tabel artikel dan users di phpMyAdmin](Dokumentasi/Screenshot%202026-11-30%20150541.png)

*Gambar 16. Database `latihan_oop` sekarang berisi tabel `artikel` dan `users`, masing-masing sudah berisi 1 baris data.*

![Gambar 12. Form tambah artikel](Dokumentasi/Screenshot%202026-11-30%20145529.png)

*Gambar 12. Form tambah artikel. Tanda `*` muncul pada field wajib (atribut `required` dari class `Form`).*

![Gambar 13. Artikel berhasil disimpan](Dokumentasi/Screenshot%202026-11-30%20145538.png)

*Gambar 13. Pesan "Artikel berhasil disimpan." setelah form dikirim.*

![Gambar 14. Form ubah artikel](Dokumentasi/Screenshot%202026-11-30%20145643.png)

*Gambar 14. Halaman ubah artikel (`/artikel/ubah?id=1`). Form sudah terisi data lama lewat atribut `default`, dan pesan "Artikel berhasil diubah." muncul setelah disimpan.*

<!-- TAMBAHKAN SCREENSHOT: daftar artikel berisi data, dan hasil hapus artikel ("Artikel berhasil dihapus.") -->

### Kesimpulan

Seluruh operasi CRUD (tambah, baca, ubah, hapus) berjalan lewat class `Form` dan `Database` di dalam struktur modular. Semua query yang menerima input memakai prepared statement, dan isi yang ditampilkan di-escape dengan `htmlspecialchars`. Menambah fitur baru cukup dengan membuat modul baru dan mendaftarkan route-nya.

---

## 12. Pengujian Routing dan Halaman 404

| No | URL | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | `/lab10_php_oop/artikel/index` | Daftar artikel tampil | Berhasil (Gambar 11) |
| 2 | `/lab10_php_oop/artikel/tambah` | Form tambah tampil | Berhasil (Gambar 12) |
| 3 | `/lab10_php_oop/artikel/ubah?id=1` | Form ubah tampil | Berhasil (Gambar 14) |
| 4 | `/lab10_php_oop/artikel/rahasia` | Halaman 404 | Berhasil (Gambar 15) |

![Gambar 15. Halaman 404](Dokumentasi/Screenshot%202026-11-30%20145715.png)

*Gambar 15. Route yang tidak ada di whitelist menampilkan "404 - Modul atau halaman tidak ditemukan" di dalam template.*

<!-- TAMBAHKAN SCREENSHOT (opsional, sesuai modul): /lab10_php_oop/admin/rahasia -->

Router hanya memuat file yang tercantum di `$routes`. Alamat yang tidak terdaftar, baik modulnya tidak ada maupun halamannya tidak ada, selalu berakhir di 404.

---

## 13. Kendala dan Solusi

| No | Kendala | Penyebab | Solusi |
|---|---|---|---|
| 1 | `mobil.php` tampil putih kosong | Kode belum tersimpan atau error PHP tidak ditampilkan | Simpan file (Ctrl + S), lalu aktifkan `display_errors` sementara untuk melihat pesan error |
| 2 | `Not Found` saat membuka `class/form.php` | File class berisi deklarasi saja dan bukan halaman, ditambah nama file beda huruf besar/kecil | Buka `form_input.php`, dan ubah nama file menjadi `Form.php` |
| 3 | `Failed opening required ... Form.php` | File belum ada di folder `class/` | Buat folder `class` dan file `Form.php` di dalamnya |
| 4 | `Class "Database" not found` dan `Undefined variable $config` | `config.php` atau `Database.php` belum dibuat atau belum tersimpan | Buat ulang kedua file di lokasi yang benar, lalu simpan |
| 5 | "Data gagal disimpan." (Gambar 9) | Email yang sama sudah tersimpan, sedangkan kolom `email` bersifat `UNIQUE` | Gunakan email yang berbeda |
| 6 | Warning `include(template/header.php)` gagal dibuka | Folder `template/` belum lengkap | Buat `header.php`, `sidebar.php`, dan `footer.php` |
| 7 | `Not Found` dari Apache pada `/artikel/index` | `.htaccess` belum bekerja: `AllowOverride None`, ada karakter nyasar di `.htaccess` | Pastikan `mod_rewrite` aktif, ubah `AllowOverride` menjadi `All`, hapus karakter nyasar, restart Apache (hasil di Gambar 11) |
| 8 | Alamat `/module/artikel/index` tidak ditemukan | Folder `module/` bukan bagian dari URL | Gunakan `/artikel/index`, router yang mencari file modulnya |
| 9 | Nama file dan class huruf kecil (`form.php`, `database.php`) | Windows tidak membedakan huruf besar/kecil, Linux dan hosting membedakan | Ubah menjadi `Form.php` dan `Database.php` agar sesuai dengan `require_once` |
| 10 | Form ubah artikel tidak terisi data lama | `Form.php` masih versi awal yang belum mendukung `default` dan `required` | Ganti dengan versi `Form.php` yang sudah dikembangkan (Latihan 2) |

---

## 14. Kesimpulan

Praktikum ini membawa project dari class dan object sederhana sampai aplikasi modular yang utuh. Class dan object memisahkan data dari perilakunya dan membuat setiap object berdiri sendiri. Class library `Form` dan `Database` membuat kode bisa dipakai ulang di banyak halaman, dan prepared statement menjaga input pengguna tidak dianggap sebagai perintah SQL. Struktur `class`, `module`, dan `template` bersama front controller, routing whitelist, dan `.htaccess` membuat aplikasi lebih rapi, aman dari pemuatan file sembarangan, dan mudah dikembangkan dengan modul baru. CRUD artikel yang berjalan penuh membuktikan semua komponen itu bisa bekerja bersama.
