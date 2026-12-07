# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

Integrasi login, registrasi, logout, session, dan hak akses pada project Praktikum 10 (PHP OOP dan Framework Modular).

| Keterangan | Isi |
|---|---|
| Nama | Azizah Rachmatania |
| NIM | 312510159 |
| Mata kuliah | Pemrograman Web |
| Praktikum | 11 - Autentikasi dan Manajemen Sesi PHP |

---

## Daftar Isi

1. [Latar belakang dan tujuan](#1-latar-belakang-dan-tujuan)
2. [Lingkungan dan lokasi penyimpanan](#2-lingkungan-dan-lokasi-penyimpanan)
3. [Struktur direktori](#3-struktur-direktori)
4. [Konsep yang dipakai](#4-konsep-yang-dipakai)
5. [Persiapan database](#5-persiapan-database)
6. [Penjelasan kode](#6-penjelasan-kode)
7. [Alur kerja aplikasi](#7-alur-kerja-aplikasi)
8. [Daftar route](#8-daftar-route)
9. [Cara menjalankan](#9-cara-menjalankan)
10. [Proses pengerjaan](#10-proses-pengerjaan)
11. [Pengujian dan dokumentasi](#11-pengujian-dan-dokumentasi)
12. [Kendala dan solusi](#12-kendala-dan-solusi)
13. [Jawaban pertanyaan pemahaman](#13-jawaban-pertanyaan-pemahaman)
14. [Kesimpulan](#14-kesimpulan)
15. [Referensi](#15-referensi)

---

## 1. Latar Belakang dan Tujuan

Project Praktikum 10 sudah berbentuk aplikasi modular. Ada class `Database` dan `Form`, front controller `index.php` dengan routing whitelist, template header, sidebar, dan footer, serta CRUD artikel. Aplikasi itu belum mengenal pengguna. Siapa pun yang membuka alamatnya bisa menambah, mengubah, dan menghapus artikel.

Praktikum 11 menutup celah itu. Saya menambahkan registrasi, login, logout, session, dan pembatasan akses ke project yang sama, tanpa membuat aplikasi baru, sesuai petunjuk modul. Struktur class, module, dan template dari Praktikum 10 tetap dipakai dan hanya diperluas.

Tujuan praktikum:

- Memahami autentikasi, otorisasi, session, dan cookie.
- Membuat registrasi pengguna dengan password yang disimpan sebagai hash.
- Membuat login, logout, dan verifikasi password.
- Mengelola session PHP dan membatasi akses route berdasarkan status login dan role.
- Menyatukan fitur autentikasi dengan Database, router, module, dan template Praktikum 10.

---

## 2. Lingkungan dan Lokasi Penyimpanan

| Komponen | Keterangan |
|---|---|
| Web server | Apache (XAMPP) dengan `mod_rewrite` aktif |
| Bahasa | PHP 8.x |
| Database | MySQL/MariaDB lewat phpMyAdmin, nama database `latihan_oop` |
| Editor | Visual Studio Code |
| Browser | Google Chrome |

Semua file project disimpan di `C:\xampp\htdocs\lab10_php_oop`. Folder ini juga yang dibaca Apache, karena `htdocs` adalah document root XAMPP. File `.htaccess` memakai `RewriteBase /lab10_php_oop/`, jadi semua URL di README ini diawali `/lab10_php_oop/`. Screenshot dokumentasi disimpan di `C:\xampp\htdocs\lab10_php_oop\dokumentasi` dan ditampilkan di README lewat path relatif.

---

## 3. Struktur Direktori

```
lab10_php_oop/                      (C:\xampp\htdocs\lab10_php_oop)
├── .htaccess                       [tetap]  rewrite URL ke index.php
├── config.php                      [tetap]  konfigurasi koneksi database
├── index.php                       [diubah] front controller, session, proteksi route
├── database.sql                    [tetap]  skema awal Praktikum 10
├── README.md                       [diperbarui]
├── mobil.php, mahasiswa.php, form_input.php,
│   terima.php, latihan3.php,
│   tes_koneksi.php, tambah_user.php [tetap]  latihan Praktikum 10
├── assets/
│   └── style.css                   [BARU]   tampilan aplikasi
├── class/
│   ├── Database.php                [diubah] ditambah findUserByEmail, registerUser
│   ├── Form.php                    [tetap]
│   └── Auth.php                    [BARU]   pemeriksaan login dan role
├── module/
│   ├── artikel/
│   │   ├── index.php               [diubah] tombol Ubah/Hapus hanya saat login
│   │   ├── tambah.php              [diubah] tampilan pesan dan kartu
│   │   └── ubah.php                [diubah] tampilan pesan dan kartu
│   ├── auth/                       [BARU]
│   │   ├── register.php
│   │   ├── login.php
│   │   └── logout.php
│   ├── dashboard/index.php         [BARU]
│   ├── profil/index.php           [BARU]
│   └── admin/kelola.php            [BARU]   khusus role admin
├── sql/
│   └── praktikum11.sql             [BARU]   perubahan tabel users
├── template/
│   ├── header.php                  [diubah] memuat CSS, menampilkan nama dan role
│   ├── sidebar.php                 [diubah] menu berubah sesuai status login
│   └── footer.php                  [tetap]
└── dokumentasi/                    [BARU]   screenshot hasil pengujian (01 sampai 10)
```

---

## 4. Konsep yang Dipakai

| Istilah | Arti | Wujudnya di project ini |
|---|---|---|
| Autentikasi | Memastikan identitas pengguna | Email dan password dicocokkan di `login.php` |
| Otorisasi | Menentukan apa yang boleh dilakukan pengguna | `Auth::requireLogin()` dan `Auth::requireRole()` di router |
| Session | Data sementara di server yang diacu lewat session ID | `$_SESSION["user"]` berisi id, nama, email, role |
| Cookie | Data kecil yang disimpan browser | Cookie `PHPSESSID` menyimpan session ID |
| Password hash | Representasi satu arah dari password | `password_hash()` saat registrasi, `password_verify()` saat login |

Alur singkatnya: browser mengirim email dan password, server mencari akun berdasarkan email, `password_verify()` memeriksa password, lalu session dibuat. Setelah itu route yang dilindungi bisa dibuka. Logout menghapus data session dan menghentikan session.

---

## 5. Persiapan Database

Tabel `users` dari Praktikum 10 hanya punya `id`, `nama`, dan `email`. Untuk menyimpan password dan hak akses, saya menambah dua kolom lewat tab SQL di phpMyAdmin (file `sql/praktikum11.sql`):

```sql
USE latihan_oop;

ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

| Kolom | Tipe | Fungsi |
|---|---|---|
| `id` | INT, primary key | Pengenal unik pengguna |
| `nama` | VARCHAR(100) | Nama yang tampil di dashboard dan header |
| `email` | VARCHAR(120), UNIQUE | Identitas login, tidak boleh kembar |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli. Panjang 255 menyisakan ruang kalau algoritma default PHP berubah |
| `role` | VARCHAR(20), default `user` | Hak akses. Pendaftar baru selalu `user` |

Hasil perubahan terlihat di phpMyAdmin:

![Gambar 1. Struktur tabel users dan artikel di database latihan_oop](dokumentasi/01_struktur_tabel_users.png)

*Gambar 1. Struktur database `latihan_oop`. Tabel `users` sekarang punya kolom `password_hash` (varchar) dan `role` (varchar, default `'user'`) di samping `id`, `nama`, dan `email`. Tabel `artikel` dari Praktikum 10 tidak berubah.*

Pada daftar indeks tabel `users` ada `email` dan `uq_users_email`. Kolom `email` sudah UNIQUE sejak Praktikum 10, lalu saya menambah indeks `uq_users_email`, sehingga kolom yang sama punya dua indeks unik. Keduanya bekerja sama dan tidak menimbulkan masalah. Kalau ingin merapikan, jalankan `ALTER TABLE users DROP INDEX uq_users_email;`.

Pengubahan role tidak lewat form. Satu akun dijadikan admin dengan query ini setelah akun itu terdaftar lewat form registrasi:

```sql
UPDATE users SET role = 'admin'
WHERE email = 'admin@example.com';
```

---

## 6. Penjelasan Kode

Bagian ini membahas file satu per satu: tujuannya, kodenya, dan alasan tiap bagian ditulis begitu.

### 6.1 `class/Database.php`: dua method baru

**Tujuan.** Semua urusan data pengguna lewat class `Database`, sama seperti data artikel. Modul `login.php` dan `register.php` cukup memanggil method, tanpa menulis SQL sendiri. Constructor, koneksi, dan method CRUD dari Praktikum 10 tidak saya ubah. Dua method ini diselipkan sebelum method `close()`.

```php
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }
```

**Penjelasan.**

- `findUserByEmail()` dipakai di dua tempat. Registrasi memakainya untuk memeriksa apakah email sudah terdaftar, login memakainya untuk mengambil data akun beserta hash-nya.
- Query memakai prepared statement. Tanda `?` menjadi tempat nilai, dan `bind_param("s", $email)` mengisinya sebagai string. Email yang diketik pengguna tidak pernah ikut tergabung ke teks SQL, jadi SQL injection tidak bisa lewat sini.
- `LIMIT 1` cukup karena email unik. `fetch_assoc() ?: null` mengembalikan satu baris sebagai array, atau `null` kalau akun tidak ada, sehingga pemanggil cukup memeriksa `if ($user)`.
- `registerUser()` menerima hash, bukan password. Pemanggilnya yang menjalankan `password_hash()`, jadi class ini tidak pernah memegang password asli.
- Variabel `$role = "user"` ditulis di dalam method, bukan menjadi parameter. Dengan begitu role admin tidak bisa dikirim dari form, siapa pun yang memanggil method ini. `bind_param("ssss", ...)` berarti keempat nilai bertipe string.
- `execute()` mengembalikan `true` atau `false`, dan nilai itu langsung diteruskan ke pemanggil untuk menentukan pesan berhasil atau gagal.

### 6.2 `class/Auth.php`: pusat pemeriksaan login dan role

**Tujuan.** Pemeriksaan "sudah login atau belum" dan "role-nya apa" dikumpulkan di satu class. Router, template, dan modul memakai satu sumber yang sama, sehingga aturannya tidak tersebar dan tidak saling berbeda.

```php
<?php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: /lab10_php_oop/auth/login");
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
```

**Penjelasan.**

- Semua method `static`, jadi dipanggil langsung dengan `Auth::check()` tanpa membuat objek.
- `check()` bernilai `true` kalau `$_SESSION["user"]` ada. Session itu hanya dibuat oleh `login.php` setelah password terbukti benar.
- `user()` mengembalikan data pengguna dari session, atau `null` kalau belum login. Operator `??` mencegah error "undefined index".
- `requireLogin()` mengalihkan pengguna yang belum login ke halaman login dengan `header("Location: ...")`. Perintah `exit` sesudahnya wajib ada, karena `header()` hanya menambah instruksi dan skrip tetap lanjut berjalan tanpa `exit`.
- `requireRole()` memanggil `requireLogin()` lebih dulu, lalu membandingkan role di session dengan role yang diminta. Operator `!==` membandingkan nilai dan tipe sekaligus. Kalau tidak cocok, server mengirim kode HTTP 403 dan menghentikan halaman.
- Class ini mengandalkan `session_start()` yang sudah dipanggil di `index.php`.

### 6.3 `index.php`: front controller, session, dan proteksi route

**Tujuan.** Semua permintaan masuk lewat satu pintu. Di sinilah session dimulai, route dicocokkan dengan whitelist, dan akses dicek sebelum halaman apa pun dikirim ke browser.

```php
<?php
session_start();
ob_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";

$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "auth/register"   => __DIR__ . "/module/auth/register.php",
    "auth/login"      => __DIR__ . "/module/auth/login.php",
    "auth/logout"     => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "profil/index"    => __DIR__ . "/module/profil/index.php",
    "admin/kelola"    => __DIR__ . "/module/admin/kelola.php"
];

$routeKey = $module . "/" . $page;

$protectedRoutes = [
    "dashboard/index",
    "profil/index",
    "artikel/tambah",
    "artikel/ubah"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// hapus artikel dikirim lewat POST ke artikel/index, jadi POST-nya harus login
if ($routeKey === "artikel/index" && $_SERVER["REQUEST_METHOD"] === "POST") {
    Auth::requireLogin();
}

if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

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

**Penjelasan blok demi blok.**

1. `session_start()` ada di baris paling atas. Session memakai cookie yang dikirim lewat header HTTP, dan header tidak bisa dikirim kalau HTML sudah tercetak. Karena itu pemanggilannya harus sebelum output apa pun.
2. `ob_start()` menampung output di buffer. `template/header.php` mencetak HTML sebelum file modul dijalankan, padahal `login.php` dan `logout.php` memanggil `header("Location: ...")` sesudahnya. Tanpa buffer, redirect itu gagal dengan error "headers already sent". Dengan buffer, isi halaman baru dikirim setelah skrip selesai atau saat `exit`.
3. Tiga `require_once` memuat `Database`, `Form`, dan `Auth`. Baris `Auth.php` harus sudah ada sebelum `header.php` dan `sidebar.php` dipakai, karena kedua template itu memanggil `Auth::check()`.
4. Bagian `$path`, `$segments`, `$module`, `$page`, dan `$routeKey` memecah URL. Alamat `/lab10_php_oop/auth/login` menjadi `module = auth`, `page = login`, dan `routeKey = auth/login`. Kalau URL kosong, defaultnya `artikel/index`.
5. `$routes` adalah whitelist. Hanya `routeKey` yang terdaftar di sini yang bisa membuka file. Path file tidak pernah dibentuk langsung dari input URL, jadi pengguna tidak bisa memaksa server membuka file lain.
6. `$protectedRoutes` berisi route yang wajib login. `in_array(..., true)` memakai perbandingan ketat. Kalau route ada di daftar itu, `Auth::requireLogin()` dijalankan sebelum template dimuat.
7. Penghapusan artikel di project ini bukan route tersendiri. Tombol Hapus mengirim POST ke `artikel/index`. Karena itu ada pemeriksaan khusus: POST ke `artikel/index` wajib login. Tanpa baris ini, orang yang belum login masih bisa menghapus artikel dengan mengirim POST sendiri, walaupun tombolnya sudah disembunyikan.
8. `admin/kelola` memakai `Auth::requireRole("admin")`, jadi login saja tidak cukup.
9. Template header dimuat, lalu route dijalankan lewat `require`. Route yang tidak ada di whitelist mendapat kode 404, kemudian footer dimuat.

### 6.4 `module/auth/register.php`: registrasi

**Tujuan.** Menerima data pendaftar, memeriksanya di sisi server, dan menyimpan akun dengan password yang sudah di-hash.

```php
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $pesan = $db->registerUser($nama, $email, $hash)
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
```

**Penjelasan.**

- Kode di dalam `if ($_SERVER["REQUEST_METHOD"] === "POST")` hanya jalan ketika form dikirim. Saat halaman dibuka biasa, bagian ini dilewati dan hanya form yang tampil.
- `trim()` membuang spasi di awal dan akhir. `?? ""` memberi nilai kosong kalau field tidak terkirim, supaya tidak muncul notice.
- Validasi berurutan: nama tidak boleh kosong dan email harus lolos `filter_var(..., FILTER_VALIDATE_EMAIL)`, password minimal 8 karakter lewat `strlen()`, lalu konfirmasi harus sama dengan password. Setiap kegagalan langsung mengisi `$pesan` dan memotong proses.
- Atribut `required`, `minlength`, dan `type="email"` di form hanya membantu pengguna. Pemeriksaan di PHP tetap wajib karena request bisa dikirim tanpa lewat form.
- `findUserByEmail()` dipanggil sebelum menyimpan, supaya pesan "Email sudah terdaftar." muncul dengan jelas. Indeks UNIQUE di database menjadi pengaman terakhir.
- `password_hash($password, PASSWORD_DEFAULT)` membuat hash dengan salt acak dan algoritma terbaik yang disediakan PHP. Hasilnya berbeda setiap kali, bahkan untuk password yang sama.
- Blok `try/catch (Throwable $e)` menangkap error database. Detail error ditulis ke log dengan `error_log()`, sedangkan pengguna hanya melihat pesan umum, sehingga struktur database tidak bocor.
- Pada bagian tampilan, `htmlspecialchars()` mengubah karakter khusus HTML menjadi teks biasa, supaya isi `$pesan` tidak dibaca browser sebagai tag. Warna pesan ditentukan dari kata "berhasil": hijau kalau ada, merah kalau tidak.

### 6.5 `module/auth/login.php`: login

**Tujuan.** Mencocokkan email dan password dengan data di database, lalu membuat session kalau cocok.

```php
<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: /lab10_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
```

**Penjelasan.**

- `findUserByEmail()` mengambil akun berdasarkan email. Kalau akun tidak ada, hasilnya `null`.
- `password_verify($password, $user["password_hash"])` membandingkan password yang diketik dengan hash di database. Hash tidak dibalik menjadi password. Fungsi ini menghitung ulang dengan salt yang tersimpan di dalam hash.
- Kondisi `$user && password_verify(...)` hanya benar kalau akun ada dan password cocok. Kalau salah satu gagal, pesannya sama: "Email atau password tidak sesuai." Pesan seragam ini disengaja, supaya orang tidak bisa menebak email mana yang terdaftar.
- `session_regenerate_id(true)` mengganti session ID segera setelah login dan menghapus ID lama. Langkah ini mencegah session fixation, yaitu penyerang yang sudah tahu session ID sebelum login lalu ikut memakainya.
- `$_SESSION["user"]` hanya diisi `id`, `nama`, `email`, dan `role`. Password dan hash sengaja tidak disimpan. `(int)` memastikan `id` bertipe angka.
- `header("Location: /lab10_php_oop/dashboard/index")` diikuti `exit` mengarahkan pengguna ke dashboard.

### 6.6 `module/auth/logout.php`: logout

**Tujuan.** Mengakhiri sesi dengan bersih, baik di server maupun di browser.

```php
<?php
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
header("Location: /lab10_php_oop/auth/login");
exit;
```

**Penjelasan.**

- `$_SESSION = []` mengosongkan data session yang sedang berjalan.
- `setcookie(session_name(), "", time() - 42000, ...)` menimpa cookie session dengan waktu kedaluwarsa di masa lalu, sehingga browser menghapusnya. Parameter `path`, `domain`, `secure`, dan `httponly` diambil dari `session_get_cookie_params()` agar cookie yang dihapus sama persis dengan cookie yang dibuat.
- `session_destroy()` menghapus data session di server.
- Setelah itu pengguna diarahkan ke halaman login. Mencoba membuka dashboard lagi akan ditolak, karena `$_SESSION["user"]` sudah tidak ada.

Catatan dari modul: untuk latihan, logout dipanggil lewat link (GET). Di aplikasi produksi, operasi yang mengubah state sebaiknya memakai POST dan token CSRF.

### 6.7 Dashboard, profil, dan halaman admin

**Tujuan.** Tiga halaman yang hanya bisa dibuka setelah login (admin juga butuh role). Ketiganya memakai `Auth::user()`, sehingga tidak perlu query database lagi.

`module/dashboard/index.php` menampilkan sambutan, kartu nama, email, role, dan pintasan menu. Isinya memakai pola ini:

```php
<?php $user = Auth::user(); ?>
<h3>Selamat datang, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</h3>
```

`module/profil/index.php` (latihan nomor 4):

```php
<?php $user = Auth::user(); ?>
<div class="judul-bar"><h2>Profil</h2></div>
<div class="card">
    <dl class="profil">
        <dt>Nama</dt>
        <dd><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></dd>
        <dt>Email</dt>
        <dd><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></dd>
        <dt>Role</dt>
        <dd><span class="badge"><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></dd>
    </dl>
</div>
```

`module/admin/kelola.php` (latihan nomor 5) hanya berisi halaman sederhana. Penjagaannya ada di router lewat `Auth::requireRole("admin")`, jadi file ini tidak mengecek role sendiri:

```php
<div class="judul-bar"><h2>Kelola (Admin)</h2></div>
<div class="card">
    <p>Halaman ini hanya dapat dibuka oleh pengguna dengan role admin.</p>
</div>
```

Setiap data pengguna dibungkus `htmlspecialchars()` sebelum dicetak. Nama yang berisi `<script>` akan tampil sebagai teks biasa, tidak dijalankan browser.

### 6.8 Template: `header.php` dan `sidebar.php`

**Tujuan.** Tampilan menyesuaikan status login. Pengunjung melihat menu Login dan Registrasi, pengguna yang sudah login melihat Dashboard, Tambah Artikel, Profil, dan Logout.

`template/sidebar.php` memakai `$routeKey` dari `index.php` untuk menandai menu yang aktif, dan `Auth::check()` untuk memilih daftar menu:

```php
<?php $rk = $routeKey ?? ""; ?>
<nav>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard/index"<?= $rk === "dashboard/index" ? ' class="aktif"' : '' ?>>Dashboard</a>
    <a href="/lab10_php_oop/artikel/index"<?= $rk === "artikel/index" ? ' class="aktif"' : '' ?>>Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah"<?= $rk === "artikel/tambah" ? ' class="aktif"' : '' ?>>Tambah Artikel</a>
    <a href="/lab10_php_oop/profil/index"<?= $rk === "profil/index" ? ' class="aktif"' : '' ?>>Profil</a>
    <a href="/lab10_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab10_php_oop/artikel/index"<?= $rk === "artikel/index" ? ' class="aktif"' : '' ?>>Daftar Artikel</a>
    <a href="/lab10_php_oop/auth/login"<?= $rk === "auth/login" ? ' class="aktif"' : '' ?>>Login</a>
    <a href="/lab10_php_oop/auth/register"<?= $rk === "auth/register" ? ' class="aktif"' : '' ?>>Registrasi</a>
<?php endif; ?>
</nav>
```

`template/header.php` memuat `assets/style.css` dan menampilkan nama serta role di pojok kanan atas ketika sudah login:

```php
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="/lab10_php_oop/assets/style.css">
</head>
<body>
<header>
    <div class="bar">
        <h1>Aplikasi Modular PHP</h1>
        <?php if (Auth::check()): $u = Auth::user(); ?>
        <div class="user">
            <?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?>
            <span class="badge"><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></span>
        </div>
        <?php endif; ?>
    </div>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
```

Menyembunyikan menu hanya soal tampilan. Orang yang tahu alamatnya tetap bisa mengetik URL `/artikel/tambah` langsung. Penjaga sebenarnya adalah `Auth::requireLogin()` di router, yang berjalan di server dan tidak bisa dilewati dari browser.

### 6.9 `module/artikel/index.php`: CRUD lama tetap jalan

**Tujuan.** Daftar artikel tetap bisa dilihat siapa saja, tetapi tombol Ubah dan Hapus hanya muncul untuk pengguna yang sudah login. Logika CRUD Praktikum 10 tidak diubah. Di file ini saya hanya membungkus kolom aksi dengan kondisi login (ditambah penyesuaian tampilan):

```php
        <td>
            <?php if (Auth::check()): ?>
                <a href="/lab10_php_oop/artikel/ubah?id=<?= e($a["id"]) ?>" class="btn btn-small">Ubah</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Hapus artikel ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= e($a["id"]) ?>">
                    <button type="submit">Hapus</button>
                </form>
            <?php else: ?>
            <em style="color:#6b7280">Login untuk mengubah</em>
            <?php endif; ?>
        </td>
```

Tombol yang hilang bukan bentuk keamanan. Penghapusan lewat POST tetap diperiksa di router seperti dijelaskan di bagian 6.3, poin 7.

### 6.10 `assets/style.css`: tampilan

Awalnya aplikasi tampil polos tanpa gaya. Saya menambah satu file CSS (tanpa framework dan tanpa koneksi internet) yang mengatur warna lewat variabel di bagian atas file, tata letak dua kolom (sidebar di kiri, konten di kanan) dengan CSS Grid, tabel, tombol, kotak pesan, kartu dashboard, dan tampilan HP yang memindahkan menu ke atas. Form buatan class `Form` juga ikut dirapikan lewat selector CSS, sehingga class `Form.php` tidak perlu diubah.

### 6.11 Fungsi PHP yang dipakai dan tujuannya

| Fungsi / perintah | Dipakai di | Tujuan |
|---|---|---|
| `session_start()` | `index.php` | Memulai atau melanjutkan session supaya `$_SESSION` bisa dipakai |
| `ob_start()` | `index.php` | Menahan output agar `header()` tetap bisa dipanggil setelah template tercetak |
| `require_once` | `index.php` | Memuat class sekali saja dan mencegah definisi ganda |
| `password_hash()` | `register.php` | Membuat hash satu arah dari password sebelum disimpan |
| `password_verify()` | `login.php` | Mencocokkan password yang diketik dengan hash di database |
| `session_regenerate_id(true)` | `login.php` | Mengganti session ID setelah login untuk mencegah session fixation |
| `session_destroy()` dan `setcookie()` | `logout.php` | Menghapus session di server dan cookie di browser |
| `header("Location: ...")` dan `exit` | `Auth.php`, `login.php`, `logout.php` | Mengalihkan halaman lalu menghentikan skrip |
| `http_response_code()` | `index.php`, `Auth.php` | Mengirim kode status 404 atau 403 |
| `filter_var(..., FILTER_VALIDATE_EMAIL)` | `register.php` | Memeriksa format email |
| `trim()` dan `strlen()` | `register.php` | Membersihkan spasi dan memeriksa panjang password |
| `prepare()`, `bind_param()`, `execute()` | `Database.php` | Prepared statement agar input tidak bisa menyusupkan SQL |
| `htmlspecialchars()` | semua halaman yang mencetak data | Mencegah XSS dengan mengubah karakter HTML menjadi teks |
| `in_array(..., true)` | `index.php` | Mengecek route terlindungi dengan perbandingan ketat |
| `error_log()` | `register.php`, `login.php` | Mencatat detail error ke log, bukan ke layar pengguna |

---

## 7. Alur Kerja Aplikasi

**Registrasi.**

1. Pengunjung membuka `/auth/register` dan mengisi nama, email, password, dan konfirmasi.
2. Server memvalidasi isian. Kalau ada yang salah, form tampil lagi dengan pesan.
3. Server mencari email di tabel `users`. Kalau sudah ada, pendaftaran ditolak.
4. Password di-hash, lalu `registerUser()` menyimpan akun dengan role `user`.
5. Pesan "Registrasi berhasil. Silakan login." tampil.

**Login sampai dashboard.**

```
Browser kirim email + password (POST /auth/login)
        |
        v
index.php  -> session_start() -> cocokkan route di whitelist
        |
        v
login.php  -> findUserByEmail(email)
        |
        +-- akun tidak ada / password_verify gagal --> pesan "Email atau password tidak sesuai."
        |
        +-- cocok --> session_regenerate_id(true)
                      $_SESSION["user"] = id, nama, email, role
                      redirect ke /dashboard/index
        |
        v
index.php  -> dashboard/index ada di $protectedRoutes
              Auth::requireLogin() -> session ada -> lanjut
        |
        v
dashboard tampil
```

**Mengakses halaman terlindungi tanpa login.** Router memanggil `Auth::requireLogin()`. Session tidak ada, jadi pengguna dialihkan ke `/auth/login` dan halaman yang diminta tidak pernah dijalankan.

**Logout.** Session dikosongkan, cookie dihapus, session dihancurkan, lalu pengguna kembali ke halaman login.

**Pembatasan role.** Untuk `admin/kelola`, router memanggil `Auth::requireRole("admin")`. Pengguna dengan role `user` mendapat respons 403 dan tulisan "403 - Anda tidak memiliki hak akses."

---

## 8. Daftar Route

| URL | Isi | Hak akses |
|---|---|---|
| `/lab10_php_oop/artikel/index` | Daftar artikel | Publik untuk melihat. Hapus (POST) wajib login |
| `/lab10_php_oop/artikel/tambah` | Form tambah artikel | Wajib login |
| `/lab10_php_oop/artikel/ubah?id=1` | Form ubah artikel | Wajib login |
| `/lab10_php_oop/auth/register` | Registrasi pengguna | Publik |
| `/lab10_php_oop/auth/login` | Login | Publik |
| `/lab10_php_oop/auth/logout` | Logout | Publik, hanya berpengaruh kalau ada session |
| `/lab10_php_oop/dashboard/index` | Dashboard | Wajib login |
| `/lab10_php_oop/profil/index` | Profil pengguna | Wajib login |
| `/lab10_php_oop/admin/kelola` | Halaman admin | Wajib login dan role `admin` |
| Selain di atas | Halaman 404 | Semua |

---

## 9. Cara Menjalankan

1. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
2. Pastikan seluruh isi project ada di `C:\xampp\htdocs\lab10_php_oop`, dengan `index.php` langsung di dalam folder itu.
3. Buka `http://localhost/phpmyadmin`, pilih database `latihan_oop`, lalu jalankan `database.sql` kalau database belum ada (tabel `users` dan `artikel`).
4. Pada tab **SQL**, jalankan perintah `ALTER TABLE` dari bagian 5. Kalau muncul error `Duplicate column name`, kolomnya sudah ada dan langkah itu dilewati.
5. Sesuaikan `config.php` kalau username atau password MySQL berbeda dari bawaan XAMPP.
6. Buka `http://localhost/lab10_php_oop/auth/register`, daftarkan akun, lalu login di `http://localhost/lab10_php_oop/auth/login`.

Akun uji yang dipakai pada dokumentasi: pengguna bernama **Dew** dengan role `user`. Email terlihat pada screenshot, sedangkan password tidak dicantumkan di dokumen ini.

---

## 10. Proses Pengerjaan

Pengerjaan saya jalankan berurutan supaya tiap tahap bisa dites sebelum lanjut.

1. **Membaca modul dan memeriksa project Praktikum 10.** Saya mencatat apa yang sudah ada: class `Database` dan `Form`, router whitelist, template, dan CRUD artikel. Dari situ terlihat bahwa penghapusan artikel berupa POST di dalam `artikel/index`, bukan route sendiri, sehingga proteksinya perlu perlakuan khusus.
2. **Mengubah database.** Tabel `users` ditambah `password_hash` dan `role`. Setelah itu struktur tabel saya cek ulang di phpMyAdmin (Gambar 1).
3. **Memperluas `Database.php`.** Dua method ditambahkan, method lama dibiarkan.
4. **Membuat `Auth.php`** dan memuatnya di `index.php`, lengkap dengan `session_start()`, `$protectedRoutes`, dan pemeriksaan role admin.
5. **Membuat modul auth.** Urutannya registrasi, login, lalu logout, dan masing-masing dites di browser sebelum lanjut ke yang berikutnya.
6. **Membuat dashboard, profil, dan halaman admin**, lalu menyesuaikan sidebar dan header.
7. **Memproteksi CRUD artikel.** Tambah dan ubah dimasukkan ke route terlindungi, penghapusan dijaga lewat pemeriksaan POST, dan tombol Ubah serta Hapus disembunyikan untuk pengunjung.
8. **Merapikan tampilan** dengan `assets/style.css`.
9. **Pengujian dan dokumentasi.** Skenario uji dijalankan dan hasilnya difoto (bagian 11).

---

## 11. Pengujian dan Dokumentasi

### 11.1 Daftar skenario

| No. | Skenario | Hasil yang diharapkan | Bukti |
|---|---|---|---|
| 1 | Membuka `/auth/register` | Form registrasi tampil | Gambar 2 |
| 2 | Data kosong atau email tidak valid | Validasi server menolak | Lihat 11.3 |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Lihat 11.3 |
| 4 | Email sudah dipakai | Pesan email sudah terdaftar | Gambar 3 |
| 5 | Registrasi valid | Data tersimpan, password berupa hash | Gambar 4 dan 11.3 |
| 6 | Login dengan password salah | Ditolak dengan pesan umum | Gambar 5 |
| 7 | Login benar | Session dibuat, dashboard terbuka | Gambar 6 |
| 8 | Dashboard tanpa login | Dialihkan ke login | Lihat 11.3 |
| 9 | Refresh dashboard | Status login tetap | Lihat 11.3 |
| 10 | Logout lalu buka dashboard | Session berakhir, akses ditolak | Lihat 11.3 |
| 11 | Route tak terdaftar | Router menampilkan 404 | Lihat 11.3 |
| 12 | Role user membuka route admin | Ditolak dengan 403 | Lihat 11.3 |

### 11.2 Hasil pengujian

**Skenario 1: form registrasi.** Saat belum login, sidebar hanya berisi Daftar Artikel, Login, dan Registrasi. Menu Registrasi menyala karena halaman ini yang sedang dibuka. Form punya empat isian (nama, email, password, konfirmasi password), tombol Daftar, dan tautan ke halaman login.

![Gambar 2. Form registrasi](dokumentasi/02_form_registrasi.png)

*Gambar 2. Halaman `/auth/register` saat pengunjung belum login.*

**Skenario 4: email sudah terdaftar.** Pendaftaran dengan email yang sudah ada di tabel `users` ditolak. Pesan merah "Email sudah terdaftar." muncul di atas form. Penolakan datang dari `findUserByEmail()` yang menemukan akun dengan email itu sebelum proses penyimpanan dijalankan.

![Gambar 3. Pesan email sudah terdaftar](dokumentasi/03_registrasi_email_sudah_terdaftar.png)

*Gambar 3. Registrasi ditolak karena email sudah terdaftar. Password pada form tampil sebagai titik.*

**Skenario 5: registrasi berhasil.** Dengan data yang valid dan email yang belum dipakai, akun tersimpan dan muncul pesan hijau "Registrasi berhasil. Silakan login." Form kembali kosong. Pesan hijau dan merah berasal dari kode yang sama, yang memilih warna berdasarkan isi pesan.

![Gambar 4. Registrasi berhasil](dokumentasi/04_registrasi_berhasil.png)

*Gambar 4. Registrasi berhasil. Akun baru otomatis memiliki role `user`.*

**Skenario 6: login gagal.** Login dengan kombinasi yang salah menampilkan pesan merah "Email atau password tidak sesuai." Pesannya sama untuk email yang tidak terdaftar maupun password yang salah, sehingga pesan itu tidak membocorkan email mana yang ada di sistem. Sidebar masih menampilkan menu pengunjung karena session tidak dibuat.

![Gambar 5. Login gagal dengan pesan umum](dokumentasi/05_login_gagal_pesan_umum.png)

*Gambar 5. Login ditolak dengan pesan umum.*

**Skenario 7: login benar.** Setelah email dan password cocok, pengguna masuk ke `/dashboard/index`. Header kanan atas menampilkan nama **Dew** dengan label role `USER`. Sidebar berganti menjadi Dashboard, Daftar Artikel, Tambah Artikel, Profil, dan Logout. Kartu di tengah menampilkan nama, email, dan role yang diambil dari `$_SESSION["user"]`.

![Gambar 6. Dashboard setelah login](dokumentasi/06_dashboard_setelah_login.png)

*Gambar 6. Dashboard setelah login berhasil.*

**Integrasi dengan CRUD Praktikum 10.** Fitur artikel dari Praktikum 10 tetap berjalan setelah autentikasi ditambahkan. Gambar 7 menunjukkan daftar artikel saat sudah login: tombol Ubah dan Hapus muncul di kolom Aksi.

![Gambar 7. Daftar artikel saat sudah login](dokumentasi/07_daftar_artikel_setelah_login.png)

*Gambar 7. Daftar artikel dengan satu data, lengkap dengan tombol Ubah dan Hapus.*

Halaman Tambah Artikel hanya bisa dibuka setelah login. Gambar 8 memperlihatkan artikel baru yang tersimpan, ditandai pesan hijau "Artikel berhasil disimpan."

![Gambar 8. Tambah artikel berhasil](dokumentasi/08_tambah_artikel_berhasil.png)

*Gambar 8. Form tambah artikel setelah penyimpanan berhasil.*

Kembali ke daftar, artikel baru muncul di urutan paling atas karena query `getAllArtikel()` mengurutkan dengan `ORDER BY id DESC`.

![Gambar 9. Daftar artikel dengan dua data](dokumentasi/09_daftar_artikel_dua_data.png)

*Gambar 9. Daftar artikel sekarang berisi dua data.*

**Latihan 4: halaman profil.** Halaman profil menampilkan nama, email, dan role dari session, tanpa query ke database.

![Gambar 10. Halaman profil](dokumentasi/10_halaman_profil.png)

*Gambar 10. Halaman `/profil/index`.*

### 11.3 Skenario lain dan cara mengujinya

Skenario berikut dijalankan lewat langkah ini, dan hasilnya mengikuti alur kode di bagian 6.

<!-- TODO: tambahkan screenshot untuk bagian 11.3 di bawah ini (validasi, hash di phpMyAdmin, logout, akses tanpa login, 404, 403) -->

- **Validasi server (skenario 2 dan 3).** Kirim form dengan email tanpa tanda `@` atau password 5 karakter. Validasi di `register.php` menolak dengan pesan "Nama dan email yang valid wajib diisi." atau "Password minimal 8 karakter." Kalau validasi browser mengganggu, ubah atribut form lewat Developer Tools, karena yang diuji adalah validasi server.
- **Hash password di database (skenario 5).** Buka tabel `users` di phpMyAdmin, tab Browse. Kolom `password_hash` harus berisi teks acak yang diawali `$2y$`, bukan password asli. Dua akun dengan password sama akan menghasilkan hash yang berbeda karena salt acak.
- **Dashboard tanpa login (skenario 8).** Buka `/dashboard/index` tanpa session. Router mengalihkan ke `/auth/login`.
- **Refresh dashboard (skenario 9).** Tekan F5 saat berada di dashboard. Halaman tetap tampil karena session masih ada di server dan cookie masih dikirim browser.
- **Logout (skenario 10).** Klik Logout, lalu ketik `/dashboard/index` di address bar. Pengguna dialihkan ke login karena `$_SESSION["user"]` sudah dihapus.
- **Route tak terdaftar (skenario 11).** Buka alamat seperti `/lab10_php_oop/halaman/ngawur`. Router menampilkan "404 - Modul atau halaman tidak ditemukan".
- **Role (skenario 12 dan pengayaan).** Daftarkan satu akun lewat form, ubah rolenya menjadi `admin` dengan query `UPDATE` dari bagian 5, lalu login dan buka `/admin/kelola`. Halaman tampil. Login dengan akun dengan role `user` dan buka alamat yang sama: muncul "403 - Anda tidak memiliki hak akses." Setelah role diubah di database, login ulang dulu karena role dibaca saat login dan disimpan di session.

---

## 12. Kendala dan Solusi

**Kendala 1: error `#1060 - Duplicate column name 'password_hash'`.**
Saat menjalankan `ALTER TABLE users ...` di phpMyAdmin, MySQL menolak dengan pesan itu. Artinya kolom `password_hash` sudah ada di tabel, karena perubahan yang sama sudah pernah dijalankan sebelumnya. Perintah `ALTER` dengan beberapa `ADD COLUMN` dibatalkan seluruhnya kalau salah satunya gagal, jadi saya tidak langsung menganggap kolom `role` sudah ada. Solusinya: buka tab Struktur tabel `users`, periksa kolom apa saja yang sudah ada, lalu tambahkan hanya kolom yang belum ada. Hasil akhirnya terlihat di Gambar 1.

**Kendala 2: tampilan lama muncul dan `/auth/register` menghasilkan 404.**
Setelah kode baru dipasang, halaman `/auth/register` menampilkan menu lama (hanya Daftar Artikel dan Tambah Artikel) dan pesan 404. Ini tanda bahwa `index.php` yang dibaca Apache masih versi Praktikum 10, yang belum punya route `auth`. File baru belum menimpa folder yang dibaca XAMPP. Solusinya: pastikan `index.php` ada langsung di `C:\xampp\htdocs\lab10_php_oop` (tidak di dalam folder bersarang), salin ulang seluruh isi project ke sana, lalu tekan Ctrl+F5 supaya browser memuat ulang CSS dan halaman terbaru.

**Kendala yang diantisipasi sejak awal.**

- *Headers already sent.* Template header mencetak HTML sebelum modul dijalankan, padahal login dan logout memakai `header("Location: ...")`. Solusinya `ob_start()` di `index.php`.
- *Hapus artikel tidak punya route sendiri.* Karena penghapusan berupa POST ke `artikel/index`, route itu tidak bisa dimasukkan begitu saja ke `$protectedRoutes` (daftar artikel harus tetap terbuka). Solusinya pemeriksaan tambahan: POST ke `artikel/index` wajib login.
- *`tambah_user.php` dari Praktikum 10.* File latihan itu memanggil `insertUser($nama, $email)` yang tidak mengisi `password_hash`. Setelah tabel berubah, file itu tidak lagi cocok. File tersebut bukan bagian dari route aplikasi, jadi dibiarkan.

---

## 13. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan autentikasi dan otorisasi?**
Autentikasi memastikan siapa pengguna itu, di project ini lewat email dan password di `login.php`. Otorisasi menentukan apa yang boleh dilakukan pengguna yang identitasnya sudah jelas. Contohnya, pengguna dengan role `user` sudah terautentikasi dan boleh membuka dashboard, tetapi tidak diotorisasi membuka `/admin/kelola`.

**2. Mengapa password tidak boleh disimpan sebagai teks biasa?**
Kalau database bocor atau dibuka orang yang tidak berhak, semua password langsung terbaca, dan banyak orang memakai password yang sama di situs lain. Dengan hash, yang tersimpan hanya hasil satu arah yang tidak bisa dikembalikan menjadi password asli. Pengelola database pun tidak bisa melihat password pengguna.

**3. Apa perbedaan `password_hash()` dan `password_verify()`?**
`password_hash()` dipakai saat registrasi untuk membuat hash dari password, lengkap dengan salt acak. `password_verify()` dipakai saat login untuk memeriksa apakah password yang diketik cocok dengan hash yang tersimpan, dan hasilnya `true` atau `false`. Yang pertama membuat, yang kedua memeriksa.

**4. Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**
Fungsi ini memulai atau melanjutkan session, sehingga `$_SESSION` bisa dipakai dan session ID dikirim ke browser lewat cookie. Cookie dikirim lewat header HTTP, dan header harus terkirim sebelum isi halaman. Kalau HTML sudah tercetak lebih dulu, PHP memberi error "headers already sent". Karena itu `session_start()` ada di baris paling atas `index.php`.

**5. Mengapa `session_regenerate_id(true)` dipanggil setelah login?**
Supaya session ID lama diganti dan tidak berlaku lagi. Kalau seorang penyerang sudah mengetahui atau menanamkan session ID sebelum korban login (session fixation), ID itu menjadi tidak berguna begitu login berhasil. Parameter `true` menghapus session lama.

**6. Data apa yang layak disimpan ke session?**
Data seperlunya yang dibutuhkan untuk mengenali pengguna dan mengatur akses: `id`, `nama`, `email`, dan `role`. Password dan `password_hash` tidak boleh masuk session, karena tidak ada kebutuhan memakainya setelah login dan menyimpannya hanya menambah risiko.

**7. Mengapa route dashboard harus diperiksa di sisi server?**
Browser dikendalikan pengguna. Pemeriksaan di HTML atau JavaScript bisa dilewati dengan mengetik URL langsung atau mengirim request manual. Pemeriksaan di server, lewat `Auth::requireLogin()` di router, berjalan sebelum halaman dikirim, sehingga tidak ada cara melewatinya dari sisi browser.

**8. Apa perbedaan menyembunyikan menu dan membatasi akses route?**
Menyembunyikan menu hanya mengubah tampilan: link tidak terlihat, tetapi alamatnya tetap bisa dibuka kalau diketik. Membatasi akses route berarti server menolak request itu, dengan redirect ke login atau respons 403. Di project ini, tombol Ubah dan Hapus disembunyikan untuk pengunjung, dan POST hapus tetap ditolak di router kalau belum login.

**9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?**
Siapa pun bisa membuka form registrasi. Kalau role bisa dipilih, pendaftar bisa memilih `admin` dan langsung punya hak penuh. Karena itu role di `registerUser()` ditetapkan `user` di dalam kode dan tidak diambil dari form. Role admin hanya bisa diberikan lewat database oleh pihak yang berwenang.

**10. Jelaskan alur login hingga dashboard ditampilkan.**
Pengguna mengisi email dan password di `/auth/login` lalu menekan Login, dan browser mengirim data lewat POST. `index.php` memulai session, mencocokkan route di whitelist, dan memuat `login.php`. Modul itu memanggil `findUserByEmail()` dengan prepared statement, lalu `password_verify()` membandingkan password dengan hash. Kalau cocok, `session_regenerate_id(true)` mengganti session ID dan data pengguna disimpan ke `$_SESSION["user"]`, kemudian pengguna dialihkan ke `/dashboard/index`. Pada permintaan berikutnya, router memanggil `Auth::requireLogin()` karena dashboard ada di `$protectedRoutes`. Session ditemukan, jadi halaman dashboard dimuat dan menampilkan nama, email, dan role. Kalau password salah atau akun tidak ada, pengguna tetap di halaman login dengan pesan umum.

---

## 14. Kesimpulan

Fitur autentikasi berhasil ditambahkan ke project Praktikum 10 tanpa membuat aplikasi baru. Registrasi menyimpan password sebagai hash, login memverifikasinya dengan `password_verify()`, dan session menyimpan identitas pengguna selama ia login. Router memeriksa login dan role di server pada setiap route yang dilindungi, sehingga halaman tambah, ubah, hapus, dashboard, profil, dan admin tidak bisa dibuka tanpa hak akses. Hasil pengujian pada Gambar 2 sampai 10 menunjukkan registrasi, penolakan email ganda, pesan login yang seragam, dashboard, dan CRUD artikel berjalan bersama fitur baru.

Struktur modular dari Praktikum 10 terbukti memudahkan penambahan fitur. Class `Auth` dan dua method di `Database` cukup menjadi tambahan, sedangkan modul baru tinggal didaftarkan di whitelist router. Saya juga belajar bahwa keamanan harus dipasang di server: menyembunyikan menu atau tombol membantu tampilan, tetapi yang menolak request adalah router. Dua kendala yang saya temui (bagian 12) sama-sama berasal dari kondisi yang tidak langsung terlihat: kolom yang ternyata sudah ada di tabel, dan file lama yang masih dibaca Apache.

Pengembangan lanjutan yang masuk akal: mengubah logout menjadi POST dengan token CSRF, membatasi percobaan login berulang, dan membuat halaman admin yang benar-benar mengelola data pengguna.

---

## 15. Referensi

- Modul Praktikum 10: PHP OOP dan Framework Modular.
- Modul Praktikum 11: Autentikasi dan Manajemen Sesi PHP.
- PHP Manual, Sessions: https://www.php.net/manual/en/book.session.php
- PHP Manual, `password_hash()`: https://www.php.net/manual/en/function.password-hash.php
- PHP Manual, `password_verify()`: https://www.php.net/manual/en/function.password-verify.php
- PHP Manual, MySQLi Prepared Statements: https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php
- Nixon, R. (2021). *Learning PHP, MySQL & JavaScript* (6th ed.). O'Reilly Media.
