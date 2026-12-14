# Praktikum 12: Integrasi API dan Web Dinamis

REST API, JSON, HTTP method, dan Fetch/AJAX pada project Praktikum 10 dan 11 (PHP OOP, Framework Modular, Autentikasi).

| Keterangan | Isi |
|---|---|
| Nama | Azizah Rachmatania |
| NIM | 312510159 |
| Mata kuliah | Pemrograman Web |
| Praktikum | 12 - Integrasi API dan Web Dinamis |

README Praktikum 11 (autentikasi dan manajemen sesi) tetap tersimpan di [README_Praktikum11.md](README_Praktikum11.md).

---

## Daftar Isi

1. [Latar belakang dan tujuan](#1-latar-belakang-dan-tujuan)
2. [Lingkungan dan lokasi penyimpanan](#2-lingkungan-dan-lokasi-penyimpanan)
3. [Struktur direktori](#3-struktur-direktori)
4. [Konsep yang dipakai](#4-konsep-yang-dipakai)
5. [Dokumentasi API](#5-dokumentasi-api)
6. [Penjelasan kode](#6-penjelasan-kode)
7. [Alur kerja](#7-alur-kerja)
8. [Cara menjalankan](#8-cara-menjalankan)
9. [Proses pengerjaan](#9-proses-pengerjaan)
10. [Pengujian dan dokumentasi](#10-pengujian-dan-dokumentasi)
11. [Kendala dan solusi](#11-kendala-dan-solusi)
12. [Jawaban pertanyaan pemahaman](#12-jawaban-pertanyaan-pemahaman)
13. [Kesimpulan](#13-kesimpulan)
14. [Referensi](#14-referensi)

---

## 1. Latar Belakang dan Tujuan

Pada Praktikum 10 dan 11, semua halaman aplikasi dibuat oleh server dalam bentuk HTML penuh. Setiap kali pengguna menambah atau menghapus artikel, browser memuat ulang seluruh halaman. Praktikum 12 menambahkan cara lain untuk bertukar data: server menyediakan **endpoint API** yang membalas dengan **JSON**, dan JavaScript di browser memanggilnya memakai **Fetch**. Hasilnya, daftar artikel bisa diambil, ditambah, diubah, dan dihapus tanpa memuat ulang halaman.

Seperti petunjuk modul, saya tidak membuat aplikasi baru. Fitur ini ditambahkan ke project yang sama. Class `Database`, modul CRUD artikel, template, router, dan fitur login dari Praktikum 10 dan 11 tetap dipakai dan tetap berjalan.

Tujuan praktikum:

- Menjelaskan API, REST, endpoint, request, response, dan JSON.
- Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
- Membangun endpoint API sederhana pada project PHP modular.
- Menghasilkan respons JSON dengan status HTTP yang sesuai.
- Mengakses API memakai Fetch dan mengolah respons JSON.
- Mengirim data dari browser ke server memakai Fetch.
- Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

---

## 2. Lingkungan dan Lokasi Penyimpanan

| Komponen | Keterangan |
|---|---|
| Web server | Apache (XAMPP) dengan `mod_rewrite` aktif |
| Bahasa | PHP 8.x dan JavaScript (Fetch API) |
| Database | MySQL/MariaDB lewat phpMyAdmin, database `latihan_oop` |
| Editor | Visual Studio Code |
| Browser | Google Chrome, dengan DevTools (tab Network) untuk memeriksa request |

Project disimpan di `C:\xampp\htdocs\lab10_php_oop`. Foto dokumentasi ada di `C:\xampp\htdocs\lab10_php_oop\dokumentasi` dan ditampilkan di README lewat path relatif.

---

## 3. Struktur Direktori

```
lab10_php_oop/                      (C:\xampp\htdocs\lab10_php_oop)
├── .htaccess                       [tetap]
├── config.php                      [tetap]
├── index.php                       [diubah] ditambah route artikel/api-demo
├── database.sql                    [tetap]
├── README.md                       [diperbarui] README Praktikum 12 (file ini)
├── README_Praktikum11.md           [BARU]   README Praktikum 11 yang lama
├── api/
│   └── artikel.php                 [BARU]   endpoint REST API artikel
├── assets/
│   ├── style.css                   [diubah] ditambah gaya halaman demo
│   └── js/
│       └── artikel-api.js          [BARU]   JavaScript Fetch
├── class/
│   ├── Database.php                [diubah] ditambah lastInsertId()
│   ├── Form.php                    [tetap]
│   └── Auth.php                    [tetap]
├── module/
│   ├── artikel/
│   │   ├── index.php               [tetap]  CRUD Praktikum 10
│   │   ├── tambah.php              [tetap]
│   │   ├── ubah.php                [tetap]
│   │   └── api-demo.php            [BARU]   halaman pemanggil API
│   ├── auth/                       [tetap]  Praktikum 11
│   ├── dashboard/                  [tetap]
│   ├── profil/                     [tetap]
│   └── admin/                      [tetap]
├── template/
│   ├── header.php                  [tetap]
│   ├── sidebar.php                 [diubah] ditambah menu Demo API
│   └── footer.php                  [tetap]
├── sql/praktikum11.sql             [tetap]
└── dokumentasi/                    foto 01-10 (Praktikum 11) dan p12_01-p12_13 (Praktikum 12)
```

Sesuai modul, endpoint dibuat sebagai file PHP mandiri di folder `api/` yang mengirim JSON murni, terpisah dari template HTML.

---

## 4. Konsep yang Dipakai

| Istilah | Arti | Wujudnya di project ini |
|---|---|---|
| API | Antarmuka komunikasi antarperangkat lunak | JavaScript di browser meminta data artikel ke PHP di server |
| REST API | Gaya perancangan API berbasis resource dan HTTP | Resource `artikel`, dioperasikan lewat method HTTP |
| Endpoint | Alamat resource yang menerima request | `/lab10_php_oop/api/artikel.php` |
| Request | Pesan dari client ke server | Method, URL, header, dan body (JSON) |
| Response | Balasan server ke client | Status HTTP, header, dan body (JSON) |
| JSON | Format pertukaran data berbentuk teks | `{"success":true,"data":[...]}` |
| Fetch / AJAX | Request HTTP asynchronous dari JavaScript | `fetch(API_URL)` di `artikel-api.js` |

**HTTP method yang dipakai:**

| Method | Tujuan | Di project ini |
|---|---|---|
| GET | Membaca data | Mengambil daftar artikel |
| POST | Membuat data | Menambah artikel |
| PUT | Mengganti seluruh resource | Mengubah judul dan isi artikel sekaligus |
| PATCH | Mengubah sebagian resource | Mengubah judul saja atau isi saja |
| DELETE | Menghapus data | Menghapus artikel |

**Status HTTP yang dipakai:**

| Kode | Arti | Dipakai ketika |
|---|---|---|
| 200 OK | Berhasil | GET, PUT, PATCH, dan DELETE berhasil |
| 201 Created | Data baru berhasil dibuat | POST berhasil |
| 400 Bad Request | Input salah | Judul atau isi kosong, ID tidak valid, body bukan JSON |
| 401 Unauthorized | Belum login | Menulis data tanpa session login |
| 403 Forbidden | Ditolak | Token CSRF tidak cocok |
| 404 Not Found | Data tidak ada | Artikel dengan ID itu tidak ditemukan |
| 405 Method Not Allowed | Method tidak didukung | Method selain GET, POST, PUT, PATCH, DELETE |
| 500 Internal Server Error | Kesalahan server | Database bermasalah atau error tak terduga |

---

## 5. Dokumentasi API

**URL endpoint:** `http://localhost/lab10_php_oop/api/artikel.php`

Semua balasan berupa JSON dengan header `Content-Type: application/json; charset=utf-8`. Balasan selalu punya field `success` (true atau false). Balasan sukses punya `data` atau `message`, balasan gagal punya `message`.

| Method | URL | Perlu login dan token CSRF | Request body | Status sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | Tidak | tidak ada | 200 |
| POST | `/api/artikel.php` | Ya | `{"judul":"...","isi":"..."}` | 201 |
| PUT | `/api/artikel.php?id=5` | Ya | `{"judul":"...","isi":"..."}` (keduanya wajib) | 200 |
| PATCH | `/api/artikel.php?id=5` | Ya | `{"judul":"..."}` atau `{"isi":"..."}` | 200 |
| DELETE | `/api/artikel.php?id=5` | Ya | tidak ada | 200 |

**Contoh GET**

```
GET /lab10_php_oop/api/artikel.php
```

```json
{
  "success": true,
  "data": [
    { "id": 4, "judul": "Fungsi Fetch pada JavaScript", "isi": "Fetch dipakai untuk ..." },
    { "id": 1, "judul": "Mengenal Konsep Class dan Object pada PHP", "isi": "Class adalah ..." }
  ]
}
```

Kalau tabel kosong, `data` berisi array kosong `[]`.

**Contoh POST**

```
POST /lab10_php_oop/api/artikel.php
Content-Type: application/json
X-CSRF-Token: <token dari halaman demo>

{"judul":"Kode Status HTTP dan Artinya","isi":"Kode 200 berarti berhasil, ..."}
```

```json
{ "success": true, "message": "Artikel berhasil ditambahkan", "id": 6 }
```

**Contoh respons gagal**

| Kondisi | Status | Isi respons |
|---|---|---|
| Belum login | 401 | `{"success":false,"message":"Silakan login terlebih dahulu"}` |
| Token CSRF salah atau tidak ada | 403 | `{"success":false,"message":"Token CSRF tidak valid"}` |
| Judul atau isi kosong | 400 | `{"success":false,"message":"Judul dan isi wajib diisi"}` |
| Judul lebih dari 200 karakter | 400 | `{"success":false,"message":"Judul maksimal 200 karakter"}` |
| ID tidak valid (`?id=abc`) | 400 | `{"success":false,"message":"ID tidak valid"}` |
| Artikel tidak ada | 404 | `{"success":false,"message":"Artikel tidak ditemukan"}` |
| Method tidak didukung | 405 | `{"success":false,"message":"Method tidak diizinkan"}` |
| Database bermasalah | 500 | `{"success":false,"message":"Terjadi kesalahan pada server"}` |

**Autentikasi.** Endpoint memakai session login dari Praktikum 11 (cookie `PHPSESSID`). GET terbuka untuk umum, sedangkan POST, PUT, PATCH, dan DELETE hanya bisa dipakai pengguna yang sudah login. Respons 401 berupa JSON, bukan redirect ke halaman login.

**Perlindungan CSRF.** Karena autentikasi memakai cookie session, browser mengirim cookie itu otomatis, termasuk dari situs lain. Karena itu request tulis juga wajib membawa token CSRF di header `X-CSRF-Token`. Token dibuat acak di halaman demo, disimpan di session, lalu dikirim JavaScript lewat header. Request tulis tanpa token yang cocok ditolak dengan 403.

---

## 6. Penjelasan Kode

### 6.1 `api/artikel.php`: endpoint REST API

**Tujuan.** Satu file endpoint yang menerima semua operasi artikel dan membalas dengan JSON murni. Endpoint tidak memuat template, jadi responsnya tidak bercampur dengan HTML.

<details>
<summary>Lihat kode lengkap api/artikel.php</summary>

```php
<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

function kirim($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

// ambil satu field teks dari body JSON, null kalau tidak ada atau bukan string
function ambilTeks($input, $key)
{
    if (!is_array($input) || !isset($input[$key]) || !is_string($input[$key])) {
        return null;
    }
    return trim($input[$key]);
}

function cekArtikel($judul, $isi)
{
    if ($judul === '' || $isi === '') {
        return 'Judul dan isi wajib diisi';
    }
    if (mb_strlen($judul, 'UTF-8') > 200) {
        return 'Judul maksimal 200 karakter';
    }
    if (strlen($isi) > 65535) {
        return 'Isi terlalu panjang';
    }
    return null;
}

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    kirim(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
}

// selain GET berarti mengubah data: wajib login dan membawa token CSRF
if ($method !== 'GET') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        kirim(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $tokenSesi = $_SESSION['csrf_token'] ?? '';
    if ($tokenSesi === '' || !hash_equals($tokenSesi, $token)) {
        kirim(403, [
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);
    }
}

// PUT, PATCH, DELETE menunjuk satu artikel lewat ?id=
$id = null;
if (in_array($method, ['PUT', 'PATCH', 'DELETE'], true)) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirim(400, [
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
    }
}

// POST, PUT, PATCH membawa data dalam body JSON
$input = null;
if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirim(400, [
            'success' => false,
            'message' => 'Body harus berupa JSON yang valid'
        ]);
    }
}

try {
    $db = new Database();

    if ($method === 'GET') {
        $data = $db->getAllArtikel();
        foreach ($data as &$baris) {
            $baris['id'] = (int) $baris['id'];
        }
        unset($baris);

        kirim(200, [
            'success' => true,
            'data' => $data
        ]);
    }

    if ($method === 'POST') {
        $judul = ambilTeks($input, 'judul') ?? '';
        $isi = ambilTeks($input, 'isi') ?? '';

        $salah = cekArtikel($judul, $isi);
        if ($salah !== null) {
            kirim(400, ['success' => false, 'message' => $salah]);
        }

        if ($db->insertArtikel($judul, $isi)) {
            kirim(201, [
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $db->lastInsertId()
            ]);
        }
        kirim(500, [
            'success' => false,
            'message' => 'Gagal menyimpan artikel'
        ]);
    }

    // PUT, PATCH, dan DELETE: artikelnya harus ada
    $lama = $db->getArtikel($id);
    if (!$lama) {
        kirim(404, [
            'success' => false,
            'message' => 'Artikel tidak ditemukan'
        ]);
    }

    if ($method === 'DELETE') {
        if ($db->deleteArtikel($id)) {
            kirim(200, [
                'success' => true,
                'message' => 'Artikel berhasil dihapus'
            ]);
        }
        kirim(500, [
            'success' => false,
            'message' => 'Gagal menghapus artikel'
        ]);
    }

    // PUT mengganti seluruh artikel, PATCH boleh sebagian
    $judul = ambilTeks($input, 'judul');
    $isi = ambilTeks($input, 'isi');

    if ($method === 'PUT') {
        $judul = $judul ?? '';
        $isi = $isi ?? '';
    } else {
        if ($judul === null && $isi === null) {
            kirim(400, [
                'success' => false,
                'message' => 'Tidak ada data yang diubah'
            ]);
        }
        $judul = $judul ?? $lama['judul'];
        $isi = $isi ?? $lama['isi'];
    }

    $salah = cekArtikel($judul, $isi);
    if ($salah !== null) {
        kirim(400, ['success' => false, 'message' => $salah]);
    }

    if ($db->updateArtikel($id, $judul, $isi)) {
        kirim(200, [
            'success' => true,
            'message' => 'Artikel berhasil diperbarui'
        ]);
    }
    kirim(500, [
        'success' => false,
        'message' => 'Gagal memperbarui artikel'
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
```

</details>

**Penjelasan blok demi blok.**

**a. Header dan fungsi pengirim balasan.** `header('Content-Type: application/json; charset=utf-8')` memberi tahu browser bahwa isinya JSON. Fungsi `kirim()` dibuat supaya setiap balasan dikirim dengan cara yang sama.

```php
function kirim($status, $payload)
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}
```

- `http_response_code($status)` mengatur kode status HTTP, jadi 201, 400, 401, dan seterusnya tidak hanya tertulis di isi JSON, tetapi juga di status response yang dilihat browser.
- `json_encode(..., JSON_UNESCAPED_UNICODE)` mengubah array PHP menjadi teks JSON. Opsi itu menjaga karakter Indonesia dan emoji tetap terbaca, tidak berubah menjadi `\uXXXX`.
- `exit` menghentikan skrip setelah balasan terkirim, sehingga tidak ada kode lain yang ikut mencetak.

**b. Fungsi bantu validasi.**

```php
// ambil satu field teks dari body JSON, null kalau tidak ada atau bukan string
function ambilTeks($input, $key)
{
    if (!is_array($input) || !isset($input[$key]) || !is_string($input[$key])) {
        return null;
    }
    return trim($input[$key]);
}

function cekArtikel($judul, $isi)
{
    if ($judul === '' || $isi === '') {
        return 'Judul dan isi wajib diisi';
    }
    if (mb_strlen($judul, 'UTF-8') > 200) {
        return 'Judul maksimal 200 karakter';
    }
    if (strlen($isi) > 65535) {
        return 'Isi terlalu panjang';
    }
    return null;
}
```

- `ambilTeks()` mengambil satu field dari body JSON. Hasilnya `null` kalau field tidak ada atau bukan string, misalnya `{"judul":["x"]}`. Pengecekan `is_string` mencegah error saat `trim()` menerima array.
- `cekArtikel()` mengumpulkan aturan validasi di satu tempat: judul dan isi tidak boleh kosong, judul maksimal 200 karakter sesuai kolom `VARCHAR(200)`, isi maksimal 65.535 byte sesuai tipe `TEXT`. Fungsi ini mengembalikan pesan kesalahan, atau `null` kalau valid.

**c. Membatasi method.**

```php
$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, PATCH, DELETE');
    kirim(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
}
```

Hanya lima method yang dilayani. Method lain mendapat 405, dan header `Allow` memberi tahu client method apa yang boleh dipakai.

**d. Autentikasi dan CSRF.**

```php
// selain GET berarti mengubah data: wajib login dan membawa token CSRF
if ($method !== 'GET') {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['user'])) {
        kirim(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu'
        ]);
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $tokenSesi = $_SESSION['csrf_token'] ?? '';
    if ($tokenSesi === '' || !hash_equals($tokenSesi, $token)) {
        kirim(403, [
            'success' => false,
            'message' => 'Token CSRF tidak valid'
        ]);
    }
}
```

- Semua method selain GET mengubah data, jadi session diperiksa lebih dulu. `session_start()` dipanggil hanya kalau session belum aktif, sesuai petunjuk modul.
- Tidak ada `$_SESSION['user']` berarti belum login, dan balasannya **401 dalam bentuk JSON**. Endpoint API tidak boleh mengalihkan ke halaman login (redirect HTML), karena yang memanggilnya adalah JavaScript.
- Token CSRF dibaca dari header `X-CSRF-Token` (di PHP menjadi `HTTP_X_CSRF_TOKEN`) dan dibandingkan dengan token di session memakai `hash_equals()`, yang aman dari serangan pengukuran waktu. Kalau tidak cocok, balasannya 403.
- Urutannya sengaja login dulu baru CSRF. Pengunjung yang belum login mendapat 401, bukan 403.

**e. Validasi ID dan body JSON.**

```php
// PUT, PATCH, DELETE menunjuk satu artikel lewat ?id=
$id = null;
if (in_array($method, ['PUT', 'PATCH', 'DELETE'], true)) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirim(400, [
            'success' => false,
            'message' => 'ID tidak valid'
        ]);
    }
}

// POST, PUT, PATCH membawa data dalam body JSON
$input = null;
if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        kirim(400, [
            'success' => false,
            'message' => 'Body harus berupa JSON yang valid'
        ]);
    }
}
```

- `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)` memastikan `?id=` berupa bilangan bulat. Nilai seperti `abc` atau `0` ditolak dengan 400.
- `file_get_contents('php://input')` membaca body mentah request. Body JSON tidak masuk ke `$_POST`, karena `$_POST` hanya terisi untuk form biasa. `json_decode(..., true)` mengubahnya menjadi array PHP. Kalau hasilnya bukan array, body dianggap bukan JSON yang valid (400).

**f. GET: membaca daftar artikel.**

```php
if ($method === 'GET') {
    $data = $db->getAllArtikel();
    foreach ($data as &$baris) {
        $baris['id'] = (int) $baris['id'];
    }
    unset($baris);

    kirim(200, [
        'success' => true,
        'data' => $data
    ]);
}
```

Endpoint memakai method `getAllArtikel()` dari class `Database`, bukan `$db->conn`. Properti `$conn` di class itu `protected`, dan modul meminta enkapsulasi dipertahankan. Kolom `id` diubah ke angka dengan `(int)` karena MySQLi mengembalikan semua nilai sebagai teks, sehingga JSON berisi `"id": 4`, bukan `"id": "4"`.

**g. POST: menambah artikel.**

```php
if ($method === 'POST') {
    $judul = ambilTeks($input, 'judul') ?? '';
    $isi = ambilTeks($input, 'isi') ?? '';

    $salah = cekArtikel($judul, $isi);
    if ($salah !== null) {
        kirim(400, ['success' => false, 'message' => $salah]);
    }

    if ($db->insertArtikel($judul, $isi)) {
        kirim(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id' => $db->lastInsertId()
        ]);
    }
    kirim(500, [
        'success' => false,
        'message' => 'Gagal menyimpan artikel'
    ]);
}
```

Judul dan isi divalidasi di server, lalu disimpan lewat `insertArtikel()`, yang memakai prepared statement. Kalau berhasil, balasannya 201 beserta `id` artikel baru dari `lastInsertId()`.

**h. Mencari artikel, lalu DELETE.**

```php
// PUT, PATCH, dan DELETE: artikelnya harus ada
$lama = $db->getArtikel($id);
if (!$lama) {
    kirim(404, [
        'success' => false,
        'message' => 'Artikel tidak ditemukan'
    ]);
}

if ($method === 'DELETE') {
    if ($db->deleteArtikel($id)) {
        kirim(200, [
            'success' => true,
            'message' => 'Artikel berhasil dihapus'
        ]);
    }
    kirim(500, [
        'success' => false,
        'message' => 'Gagal menghapus artikel'
    ]);
}
```

Sebelum mengubah atau menghapus, artikel dicari dulu lewat `getArtikel($id)`. Kalau tidak ada, balasannya 404. Cara ini menggantikan pemeriksaan jumlah baris yang terpengaruh, karena method `Database` yang ada hanya mengembalikan true atau false, dan class tidak perlu diubah banyak.

**i. PUT dan PATCH.**

```php
// PUT mengganti seluruh artikel, PATCH boleh sebagian
$judul = ambilTeks($input, 'judul');
$isi = ambilTeks($input, 'isi');

if ($method === 'PUT') {
    $judul = $judul ?? '';
    $isi = $isi ?? '';
} else {
    if ($judul === null && $isi === null) {
        kirim(400, [
            'success' => false,
            'message' => 'Tidak ada data yang diubah'
        ]);
    }
    $judul = $judul ?? $lama['judul'];
    $isi = $isi ?? $lama['isi'];
}

$salah = cekArtikel($judul, $isi);
if ($salah !== null) {
    kirim(400, ['success' => false, 'message' => $salah]);
}

if ($db->updateArtikel($id, $judul, $isi)) {
    kirim(200, [
        'success' => true,
        'message' => 'Artikel berhasil diperbarui'
    ]);
}
kirim(500, [
    'success' => false,
    'message' => 'Gagal memperbarui artikel'
]);
```

PUT mengganti seluruh artikel, jadi judul dan isi wajib ada. PATCH boleh mengirim salah satu saja, dan field yang tidak dikirim memakai nilai lama dari database.

**j. Penanganan error.**

```php
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, [
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
```

Semua kode database berada di dalam `try`. Kalau ada error, misalnya MySQL mati, detailnya hanya ditulis ke log lewat `error_log()`, sedangkan client menerima pesan umum dengan status 500. Detail error database tidak dikirim ke client, sesuai prinsip keamanan API di modul.

### 6.2 `class/Database.php`: satu method tambahan

**Tujuan.** Endpoint membutuhkan id artikel yang baru dibuat untuk dikirim di balasan 201. Method `insertArtikel()` dari Praktikum 10 hanya mengembalikan true atau false, sehingga saya menambah satu method publik tanpa mengubah method lainnya.

```php
public function lastInsertId()
{
    return $this->conn->insert_id;
}
```

Method `getAllArtikel()`, `getArtikel()`, `insertArtikel()`, `updateArtikel()`, dan `deleteArtikel()` yang sudah ada dari Praktikum 10 dipakai langsung oleh endpoint. Semuanya memakai prepared statement, jadi input dari API tidak bisa menyusupkan SQL.

### 6.3 `assets/js/artikel-api.js`: JavaScript Fetch

**Tujuan.** Mengambil data dari endpoint dan menampilkannya, serta mengirim data form ke server tanpa memuat ulang halaman.

<details>
<summary>Lihat kode lengkap artikel-api.js</summary>

```js
const API_URL = '/lab10_php_oop/api/artikel.php';

const demo = document.getElementById('api-demo');
const csrfToken = demo ? demo.dataset.csrf : '';
const sudahLogin = demo ? demo.dataset.login === '1' : false;

const form = document.getElementById('form-artikel');
const tombolSimpan = document.getElementById('tombol-simpan');
const tombolBatal = document.getElementById('tombol-batal');
const judulForm = document.getElementById('judul-form');

// null = mode tambah, angka = sedang mengubah artikel dengan id tersebut
let idDiubah = null;

function tampilPesan(teks, jenis) {
    const pesan = document.getElementById('pesan-api');
    pesan.className = teks ? 'alert ' + jenis : '';
    pesan.textContent = teks;
}

async function bacaJson(response) {
    try {
        return await response.json();
    } catch (error) {
        throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')');
    }
}

async function kirimRequest(method, url, body) {
    const opsi = { method: method, headers: { 'X-CSRF-Token': csrfToken } };
    if (body !== undefined) {
        opsi.headers['Content-Type'] = 'application/json';
        opsi.body = JSON.stringify(body);
    }

    const response = await fetch(url, opsi);
    const result = await bacaJson(response);
    if (!response.ok) {
        throw new Error(result.message || 'HTTP ' + response.status);
    }
    return result;
}

function buatItem(artikel) {
    const item = document.createElement('article');
    const judul = document.createElement('h3');
    const isi = document.createElement('p');

    // textContent, bukan innerHTML, supaya tag HTML tampil sebagai teks
    judul.textContent = artikel.judul;
    isi.textContent = artikel.isi;
    item.append(judul, isi);

    if (sudahLogin) {
        const aksi = document.createElement('div');
        aksi.className = 'aksi-api';

        const ubah = document.createElement('button');
        ubah.type = 'button';
        ubah.className = 'btn btn-small';
        ubah.textContent = 'Ubah';
        ubah.addEventListener('click', () => mulaiUbah(artikel));

        const hapus = document.createElement('button');
        hapus.type = 'button';
        hapus.className = 'btn btn-small btn-danger';
        hapus.textContent = 'Hapus';
        hapus.addEventListener('click', () => hapusArtikel(artikel.id));

        aksi.append(ubah, hapus);
        item.appendChild(aksi);
    }

    return item;
}

async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            container.appendChild(buatItem(artikel));
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}

function mulaiUbah(artikel) {
    idDiubah = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('isi').value = artikel.isi;
    judulForm.textContent = 'Ubah Artikel #' + artikel.id;
    tombolSimpan.textContent = 'Simpan Perubahan';
    tombolBatal.hidden = false;
    tampilPesan('', '');
    form.scrollIntoView({ behavior: 'smooth' });
}

function batalUbah() {
    idDiubah = null;
    form.reset();
    judulForm.textContent = 'Tambah Artikel';
    tombolSimpan.textContent = 'Simpan Artikel';
    tombolBatal.hidden = true;
}

async function hapusArtikel(id) {
    if (!confirm('Hapus artikel ini?')) {
        return;
    }

    try {
        const result = await kirimRequest('DELETE', API_URL + '?id=' + id);
        if (idDiubah === id) {
            batalUbah();
        }
        tampilPesan(result.message, 'ok');
        await loadArtikel();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, 'err');
    }
}

if (form) {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        const mengubah = idDiubah !== null;

        tampilPesan('Mengirim data...', 'info');
        tombolSimpan.disabled = true;

        try {
            const result = mengubah
                ? await kirimRequest('PUT', API_URL + '?id=' + idDiubah, payload)
                : await kirimRequest('POST', API_URL, payload);

            batalUbah();
            tampilPesan(result.message, 'ok');
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, 'err');
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    tombolBatal.addEventListener('click', () => {
        batalUbah();
        tampilPesan('', '');
    });
}

document.addEventListener('DOMContentLoaded', loadArtikel);
```

</details>

**a. Konstanta dan state.**

```js
const API_URL = '/lab10_php_oop/api/artikel.php';

const demo = document.getElementById('api-demo');
const csrfToken = demo ? demo.dataset.csrf : '';
const sudahLogin = demo ? demo.dataset.login === '1' : false;

const form = document.getElementById('form-artikel');
const tombolSimpan = document.getElementById('tombol-simpan');
const tombolBatal = document.getElementById('tombol-batal');
const judulForm = document.getElementById('judul-form');

// null = mode tambah, angka = sedang mengubah artikel dengan id tersebut
let idDiubah = null;
```

`API_URL` menyimpan alamat endpoint. Token CSRF dan status login dibaca dari atribut `data-csrf` dan `data-login` pada elemen `#api-demo`, yang diisi PHP saat halaman dibuat. Variabel `idDiubah` menandai apakah form sedang mode tambah (`null`) atau mode ubah (berisi id artikel).

**b. Fungsi bantu.**

```js
function tampilPesan(teks, jenis) {
    const pesan = document.getElementById('pesan-api');
    pesan.className = teks ? 'alert ' + jenis : '';
    pesan.textContent = teks;
}

async function bacaJson(response) {
    try {
        return await response.json();
    } catch (error) {
        throw new Error('Respons server bukan JSON (HTTP ' + response.status + ')');
    }
}

async function kirimRequest(method, url, body) {
    const opsi = { method: method, headers: { 'X-CSRF-Token': csrfToken } };
    if (body !== undefined) {
        opsi.headers['Content-Type'] = 'application/json';
        opsi.body = JSON.stringify(body);
    }

    const response = await fetch(url, opsi);
    const result = await bacaJson(response);
    if (!response.ok) {
        throw new Error(result.message || 'HTTP ' + response.status);
    }
    return result;
}
```

- `tampilPesan()` menampilkan pesan di halaman dengan warna sesuai jenisnya (sukses, gagal, atau info).
- `bacaJson()` membungkus `response.json()`. Kalau server membalas sesuatu yang bukan JSON, misalnya halaman HTML 404, pesan error yang muncul jelas, bukan error teknis yang membingungkan.
- `kirimRequest()` dipakai bersama oleh POST, PUT, dan DELETE. Fungsi ini menyisipkan header `X-CSRF-Token`, mengubah data menjadi teks JSON dengan `JSON.stringify()` dan header `Content-Type: application/json`, lalu memeriksa `response.ok`. Kalau statusnya 4xx atau 5xx, fungsi melempar error berisi pesan dari server.

**c. Menampilkan data (GET).**

```js
async function loadArtikel() {
    const container = document.getElementById('daftar-artikel');
    container.textContent = 'Memuat data...';

    try {
        const response = await fetch(API_URL);
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const result = await response.json();
        if (!result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        container.replaceChildren();
        result.data.forEach((artikel) => {
            container.appendChild(buatItem(artikel));
        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }
    } catch (error) {
        container.textContent = 'Gagal memuat data: ' + error.message;
        console.error(error);
    }
}
```

- `fetch(API_URL)` mengirim GET. Kondisi `response.ok` diperiksa lebih dulu, karena `fetch` tidak melempar error untuk status 404 atau 500.
- Ada tiga keadaan tampilan: **loading** ("Memuat data..."), **kosong** ("Belum ada artikel."), dan **error** ("Gagal memuat data: ...").
- `buatItem()` membuat elemen artikel memakai `createElement` dan `textContent`, bukan `innerHTML`. Isi artikel yang mengandung tag HTML, misalnya `<script>`, tampil sebagai teks biasa dan tidak dijalankan browser (mencegah XSS).

```js
function buatItem(artikel) {
    const item = document.createElement('article');
    const judul = document.createElement('h3');
    const isi = document.createElement('p');

    // textContent, bukan innerHTML, supaya tag HTML tampil sebagai teks
    judul.textContent = artikel.judul;
    isi.textContent = artikel.isi;
    item.append(judul, isi);

    if (sudahLogin) {
        const aksi = document.createElement('div');
        aksi.className = 'aksi-api';

        const ubah = document.createElement('button');
        ubah.type = 'button';
        ubah.className = 'btn btn-small';
        ubah.textContent = 'Ubah';
        ubah.addEventListener('click', () => mulaiUbah(artikel));

        const hapus = document.createElement('button');
        hapus.type = 'button';
        hapus.className = 'btn btn-small btn-danger';
        hapus.textContent = 'Hapus';
        hapus.addEventListener('click', () => hapusArtikel(artikel.id));

        aksi.append(ubah, hapus);
        item.appendChild(aksi);
    }

    return item;
}
```

Tombol Ubah dan Hapus hanya dibuat kalau pengguna sudah login (`sudahLogin`).

**d. Mengirim data (POST dan PUT) dan menghapus (DELETE).**

```js
function mulaiUbah(artikel) {
    idDiubah = artikel.id;
    document.getElementById('judul').value = artikel.judul;
    document.getElementById('isi').value = artikel.isi;
    judulForm.textContent = 'Ubah Artikel #' + artikel.id;
    tombolSimpan.textContent = 'Simpan Perubahan';
    tombolBatal.hidden = false;
    tampilPesan('', '');
    form.scrollIntoView({ behavior: 'smooth' });
}

function batalUbah() {
    idDiubah = null;
    form.reset();
    judulForm.textContent = 'Tambah Artikel';
    tombolSimpan.textContent = 'Simpan Artikel';
    tombolBatal.hidden = true;
}

async function hapusArtikel(id) {
    if (!confirm('Hapus artikel ini?')) {
        return;
    }

    try {
        const result = await kirimRequest('DELETE', API_URL + '?id=' + id);
        if (idDiubah === id) {
            batalUbah();
        }
        tampilPesan(result.message, 'ok');
        await loadArtikel();
    } catch (error) {
        tampilPesan('Gagal: ' + error.message, 'err');
    }
}
```

```js
if (form) {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        const mengubah = idDiubah !== null;

        tampilPesan('Mengirim data...', 'info');
        tombolSimpan.disabled = true;

        try {
            const result = mengubah
                ? await kirimRequest('PUT', API_URL + '?id=' + idDiubah, payload)
                : await kirimRequest('POST', API_URL, payload);

            batalUbah();
            tampilPesan(result.message, 'ok');
            await loadArtikel();
        } catch (error) {
            tampilPesan('Gagal: ' + error.message, 'err');
        } finally {
            tombolSimpan.disabled = false;
        }
    });

    tombolBatal.addEventListener('click', () => {
        batalUbah();
        tampilPesan('', '');
    });
}

document.addEventListener('DOMContentLoaded', loadArtikel);
```

- `event.preventDefault()` menghentikan pengiriman form biasa, supaya halaman tidak dimuat ulang.
- Data form diambil, di-`trim()`, dan dikirim sebagai JSON. Kalau `idDiubah` berisi angka, request yang dikirim adalah **PUT** ke `?id=...`, kalau tidak maka **POST**.
- Tombol simpan dinonaktifkan selama request berjalan supaya tidak terkirim dua kali, dan diaktifkan lagi di blok `finally`.
- Setelah berhasil, `loadArtikel()` dipanggil lagi sehingga daftar langsung diperbarui tanpa reload.
- `hapusArtikel()` meminta konfirmasi, lalu mengirim **DELETE**.

### 6.4 `module/artikel/api-demo.php`: halaman pemanggil API

**Tujuan.** Halaman yang memuat daftar artikel dari API dan menyediakan form tambah atau ubah artikel.

```php
<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$login = Auth::check();
?>
<div id="api-demo"
     data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
     data-login="<?= $login ? '1' : '0' ?>">

    <div class="judul-bar">
        <h2>Daftar Artikel dari API</h2>
        <a class="btn btn-small" href="/lab10_php_oop/api/artikel.php" target="_blank">Lihat JSON</a>
    </div>

    <div id="pesan-api" aria-live="polite"></div>

    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>

    <div class="card">
        <h3 id="judul-form">Tambah Artikel</h3>
        <?php if (!$login): ?>
            <p class="catatan">Daftar artikel bisa dilihat tanpa login. Untuk menyimpan artikel, login dulu.</p>
        <?php endif; ?>

        <form id="form-artikel">
            <p>
                <label for="judul">Judul</label><br>
                <input type="text" id="judul" maxlength="200" required>
            </p>
            <p>
                <label for="isi">Isi</label><br>
                <textarea id="isi" rows="5" required></textarea>
            </p>
            <button type="submit" id="tombol-simpan">Simpan Artikel</button>
            <button type="button" id="tombol-batal" class="btn" hidden>Batal</button>
        </form>
    </div>
</div>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>
```

- Bagian atas membuat token CSRF acak dengan `bin2hex(random_bytes(32))` kalau belum ada di session. Token itu dicetak ke atribut `data-csrf` dengan `htmlspecialchars()`, lalu dibaca JavaScript.
- Atribut `data-login` memberi tahu JavaScript apakah tombol Ubah dan Hapus perlu ditampilkan.
- Form sengaja tetap tampil untuk pengunjung yang belum login, dengan catatan bahwa menyimpan memerlukan login. Dengan begitu penolakan 401 dari server bisa dilihat langsung di halaman.
- Tag `<script ... defer>` memuat `artikel-api.js` setelah halaman selesai dibaca.

### 6.5 Route dan menu

Halaman demo didaftarkan ke whitelist router di `index.php`, tanpa pembatasan login karena daftar artikel boleh dilihat siapa saja:

```php
"artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
"artikel/api-demo" => __DIR__ . "/module/artikel/api-demo.php",
```

Menu Demo API ditambahkan ke `template/sidebar.php` untuk pengunjung maupun pengguna yang sudah login. Endpoint `api/artikel.php` sendiri tidak perlu didaftarkan di router, karena file itu diakses langsung. Aturan `.htaccess` hanya mengalihkan permintaan ke `index.php` kalau filenya tidak ada.

### 6.6 Fungsi dan perintah yang dipakai

| Fungsi / perintah | Dipakai di | Tujuan |
|---|---|---|
| `header('Content-Type: application/json; charset=utf-8')` | `artikel.php` | Menandai respons sebagai JSON |
| `http_response_code()` | `artikel.php` | Mengirim status HTTP yang tepat (201, 400, 401, 404, dan lainnya) |
| `json_encode()` | `artikel.php` | Mengubah array PHP menjadi teks JSON |
| `json_decode(file_get_contents('php://input'), true)` | `artikel.php` | Membaca body JSON dari request menjadi array |
| `filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)` | `artikel.php` | Memvalidasi ID di query string |
| `trim()`, `is_string()`, `mb_strlen()` | `artikel.php` | Membersihkan dan memvalidasi input |
| `session_start()`, `$_SESSION['user']` | `artikel.php` | Memeriksa apakah pengguna sudah login |
| `hash_equals()` | `artikel.php` | Membandingkan token CSRF dengan aman |
| `bin2hex(random_bytes(32))` | `api-demo.php` | Membuat token CSRF acak |
| prepared statement (`prepare`, `bind_param`, `execute`) | `Database.php` | Mencegah SQL injection |
| `error_log()` | `artikel.php` | Mencatat detail error di log, bukan ke client |
| `fetch()` | `artikel-api.js` | Mengirim request HTTP dari JavaScript |
| `response.ok`, `response.json()` | `artikel-api.js` | Memeriksa status dan membaca JSON balasan |
| `JSON.stringify()` | `artikel-api.js` | Mengubah objek JavaScript menjadi teks JSON |
| `event.preventDefault()` | `artikel-api.js` | Mencegah form memuat ulang halaman |
| `textContent` dan `createElement` | `artikel-api.js` | Menampilkan data sebagai teks, bukan HTML |
| `async` / `await`, `try` / `catch` | `artikel-api.js` | Menulis kode asynchronous yang mudah dibaca dan menangani error |

---

## 7. Alur Kerja

**Menampilkan daftar artikel (GET).**

```
Browser membuka /artikel/api-demo
   |
   v
index.php -> api-demo.php membuat halaman + token CSRF -> script artikel-api.js dimuat
   |
   v
loadArtikel(): fetch('/lab10_php_oop/api/artikel.php')      GET
   |
   v
artikel.php -> new Database() -> getAllArtikel() -> kirim(200, {success, data})
   |
   v
JavaScript: response.ok? -> response.json() -> buat elemen <article> -> tampil di #daftar-artikel
```

**Menambah artikel (POST).**

```
Pengguna mengisi form -> klik "Simpan Artikel"
   |
   v
JavaScript: preventDefault(), JSON.stringify({judul, isi}),
            header Content-Type + X-CSRF-Token
   |
   v
POST /api/artikel.php
   |
   v
Server memeriksa berurutan:
   belum login?              -> 401 (JSON)
   token CSRF tidak cocok?   -> 403
   body bukan JSON?          -> 400
   judul/isi kosong?         -> 400
   insertArtikel() berhasil  -> 201 + id baru
   |
   v
JavaScript: tampilkan pesan -> loadArtikel() -> daftar diperbarui tanpa reload
```

**Mengubah dan menghapus.** Klik **Ubah** memindahkan data artikel ke form dan mengganti mode menjadi ubah. Saat disimpan, JavaScript mengirim `PUT /api/artikel.php?id=N`. Klik **Hapus** mengirim `DELETE /api/artikel.php?id=N` setelah konfirmasi. Server memeriksa login, token CSRF, dan ID, lalu memastikan artikelnya ada (kalau tidak, 404) sebelum mengubah atau menghapus.

---

## 8. Cara Menjalankan

1. Buka XAMPP Control Panel, lalu jalankan **Apache** dan **MySQL**.
2. Pastikan project ada di `C:\xampp\htdocs\lab10_php_oop`, termasuk folder `api/` dan `assets/js/`.
3. Pastikan database `latihan_oop` dengan tabel `artikel` dan `users` sudah ada (lihat `database.sql` dan `sql/praktikum11.sql`).
4. Buka `http://localhost/lab10_php_oop/api/artikel.php`. Halaman harus berisi JSON.
5. Login di `http://localhost/lab10_php_oop/auth/login`.
6. Buka `http://localhost/lab10_php_oop/artikel/api-demo` (menu **Demo API**). Daftar artikel dimuat otomatis, dan form di bawahnya bisa dipakai untuk menambah, mengubah, atau menghapus artikel tanpa reload.
7. Untuk memeriksa request, buka DevTools (F12), tab **Network**, lalu filter **Fetch/XHR**.

Setelah mengganti file CSS atau JavaScript, tekan **Ctrl+F5** supaya browser memuat versi terbaru.

Akun uji: pengguna bernama **Dew** dengan role `user`. Password tidak dicantumkan di dokumen ini.

---

## 9. Proses Pengerjaan

1. **Membaca modul dan memeriksa class `Database`.** Properti `$conn` ternyata `protected`, jadi endpoint harus memakai method publik. Method CRUD artikel dari Praktikum 10 sudah lengkap, hanya id artikel baru yang belum bisa diambil.
2. **Menambah `lastInsertId()`** ke `Database.php`.
3. **Membuat endpoint GET** di `api/artikel.php` dan mengujinya di browser sampai JSON tampil tanpa HTML.
4. **Membuat halaman pemanggil dan JavaScript Fetch**: `module/artikel/api-demo.php`, `artikel-api.js`, route baru di `index.php`, dan menu di sidebar.
5. **Menambah POST** dengan pengecekan login, validasi input, dan status 201.
6. **Menambah perlindungan CSRF** karena endpoint memakai cookie session.
7. **Menambah PUT, PATCH, dan DELETE** sebagai pengayaan, dengan validasi ID dan pengecekan artikel ada.
8. **Pengujian lewat DevTools Network**, lalu mengumpulkan foto dokumentasi (bagian 10).
9. **Memastikan fitur Praktikum 10 dan 11** (CRUD lama, login, dashboard) tetap berjalan.

**Kesesuaian dengan latihan modul:**

| Latihan | Terpenuhi lewat |
|---|---|
| 1. Endpoint GET dari tabel Praktikum 10 | `GET /api/artikel.php` (tabel `artikel`) |
| 2. Frontend dengan loading, empty, dan error state | `loadArtikel()` di `artikel-api.js` |
| 3. POST tanpa reload | Form di halaman demo |
| 4. POST hanya untuk pengguna login | Pengecekan `$_SESSION['user']` (401) |
| 5. Pengayaan PUT/PATCH dan DELETE | Endpoint dan tombol Ubah, Hapus |
| 6. Dokumentasi request dan response di Network | Bagian 10 |
| 7. CRUD dan autentikasi lama tetap berjalan | Gambar 10 dan 11 |

---

## 10. Pengujian dan Dokumentasi

### 10.1 Daftar skenario

| No. | Skenario | Hasil yang diharapkan | Bukti |
|---|---|---|---|
| 1 | GET endpoint artikel | Status 200 dan JSON daftar artikel | Gambar 1, 2, 3 |
| 2 | GET saat tabel kosong | `data` berupa array kosong | Penjelasan kode (6.1 f) |
| 3 | POST tanpa judul atau isi | Status 400 dan pesan validasi | Gambar 7 |
| 4 | POST tanpa login | Status 401 dan JSON, bukan redirect HTML | Gambar 8 |
| 5 | POST valid setelah login | Status 201 dan data tersimpan | Gambar 4, 5, 6 |
| 6 | Method tidak didukung | Status 405 | Lihat 10.3 |
| 7 | Database tidak tersedia | Status 500 dengan pesan umum | Lihat 10.3 |
| 8 | Fetch gagal jaringan | Pesan error terlihat di halaman | Lihat 10.3 |
| 9 | Data berisi karakter HTML | Tampil sebagai teks, tidak dieksekusi | Lihat 10.3 |
| Pengayaan | DELETE | Status 200 dan artikel hilang | Gambar 9 |
| Integrasi | CRUD dan login Praktikum 10 dan 11 | Tetap berjalan | Gambar 10, 11 |

### 10.2 Hasil pengujian

**Skenario 1: GET endpoint dan JSON.** Membuka `/api/artikel.php` di browser menampilkan JSON murni tanpa menu, header, atau footer HTML. Terdapat `"success": true` dan `data` berisi tiga artikel (id 4, 2, dan 1). Kotak Pretty-print dicentang hanya agar JSON mudah dibaca.

![Gambar 1. JSON hasil GET endpoint artikel](dokumentasi/p12_01_json_endpoint_get.png)

*Gambar 1. Respons GET `/api/artikel.php` berupa JSON dengan struktur `success` dan `data`.*

Pada DevTools tab Network, baris `artikel.php` menunjukkan `Request Method: GET`, `Status Code: 200 OK`, dan header `Content-Type: application/json; charset=utf-8`. Header ini berasal dari baris `header('Content-Type: ...')` di `artikel.php`.

![Gambar 2. Status 200 dan header Content-Type application/json](dokumentasi/p12_02_header_status_200_content_type.png)

*Gambar 2. Detail request GET di tab Network: status 200 OK dan Content-Type JSON.*

**Halaman pemanggil dengan Fetch (GET).** Halaman `/artikel/api-demo` dimuat oleh server (`api-demo` 200), lalu memuat `style.css` dan `artikel-api.js`. Setelah itu JavaScript mengirim request `fetch` ke `artikel.php` (200, jenis fetch, initiator `artikel-api.js`), dan daftar artikel muncul di halaman. Tombol Ubah dan Hapus tampil karena pengguna sudah login.

![Gambar 3. Halaman demo memuat daftar artikel lewat Fetch](dokumentasi/p12_03_halaman_demo_fetch_get.png)

*Gambar 3. Halaman Demo API dan request fetch GET di tab Network.*

**Skenario 5: POST valid setelah login (201).** Form diisi lalu disimpan. Halaman tidak dimuat ulang, namun kotak hijau "Artikel berhasil ditambahkan" muncul dan daftar langsung berubah. Filter Fetch/XHR memperlihatkan tiga request berurutan: GET awal (200), POST (**201**), dan GET ulang untuk memperbarui daftar (200).

![Gambar 4. POST berhasil dengan status 201](dokumentasi/p12_04_post_berhasil_201_network.png)

*Gambar 4. Setelah menyimpan: pesan sukses di halaman, dan di Network ada GET 200, POST 201, GET 200.*

Request payload yang dikirim browser berbentuk JSON berisi `judul` dan `isi`. Data itu dibuat oleh `JSON.stringify()` di `kirimRequest()`.

![Gambar 5. Request payload berupa JSON](dokumentasi/p12_05_post_request_payload.png)

*Gambar 5. Tab Payload: `{judul: "Kode Status HTTP dan Artinya", isi: "Kode 200 berarti berhasil, ..."}`.*

Balasan server untuk request itu adalah JSON `{"success":true,"message":"Artikel berhasil ditambahkan","id":6}`. Nilai `id` berasal dari `lastInsertId()`.

![Gambar 6. Response JSON dari POST](dokumentasi/p12_06_post_response_json.png)

*Gambar 6. Tab Response: balasan sukses berisi pesan dan id artikel baru.*

<!--
Bukti data tersimpan di database (modul bagian 13 poin 4).
Setelah foto phpMyAdmin (tabel artikel, tab Telusuri) disimpan sebagai
dokumentasi/p12_14_data_tersimpan_phpmyadmin.png, hapus tanda komentar pada
tiga baris di bawah ini.

**Bukti data tersimpan.** Di phpMyAdmin, tabel `artikel` pada database `latihan_oop` berisi artikel yang dikirim lewat API.

![Gambar 14. Data artikel tersimpan di tabel artikel](dokumentasi/p12_14_data_tersimpan_phpmyadmin.png)

*Gambar 14. Tabel `artikel` di phpMyAdmin memuat artikel hasil POST.*
-->

**Skenario 3: input tidak valid ditolak (400).** Form dikirim dengan isi kosong. Server membalas 400, dan JavaScript menampilkan pesan "Gagal: Judul dan isi wajib diisi" dalam kotak merah. Di tab Network, request POST tampil dengan status **400** berwarna merah, sedangkan GET di atasnya (200) adalah pemuatan daftar awal. Validasi ini dilakukan di server oleh `cekArtikel()`, jadi tetap berlaku walaupun validasi di browser dilewati.

![Gambar 7. Input tidak valid ditolak dengan status 400](dokumentasi/p12_07_post_input_tidak_valid_400.png)

*Gambar 7. Pesan validasi dari server di halaman, dan request POST berstatus 400 di Network.*

**Skenario 4: POST tanpa login (401).** Pada halaman demo yang dibuka tanpa login terlihat catatan "Daftar artikel bisa dilihat tanpa login. Untuk menyimpan artikel, login dulu." Saat form dikirim, server membalas **401**, bukan mengalihkan ke halaman login. Artinya JavaScript menerima JSON dan bisa menampilkan pesannya.

![Gambar 8. POST tanpa login ditolak dengan status 401](dokumentasi/p12_08_post_tanpa_login_401.png)

*Gambar 8. Request POST berstatus 401 (merah) karena belum login.*

**Pengayaan: DELETE.** Setelah klik Hapus dan konfirmasi, JavaScript mengirim `DELETE` ke `artikel.php?id=3`. Statusnya 200, kotak hijau "Artikel berhasil dihapus" muncul, dan daftar dimuat ulang tanpa artikel yang dihapus (baris terakhir 200 adalah pemuatan ulang daftar).

![Gambar 9. DELETE berhasil](dokumentasi/p12_09_delete_berhasil_200.png)

*Gambar 9. Request `artikel.php?id=3` berstatus 200, pesan sukses tampil di halaman.*

**Integrasi: Praktikum 10 dan 11 tetap berjalan.** Login masih bekerja. Request `login` dijawab 302 (redirect), dilanjutkan `index` dashboard 200, dan session membuat nama pengguna tampil di header.

![Gambar 10. Login dan dashboard tetap berjalan](dokumentasi/p12_10_login_session_dashboard.png)

*Gambar 10. Login (302) dan dashboard (200), fitur Praktikum 11 tidak terganggu.*

CRUD artikel dari Praktikum 10 juga tetap berjalan. Form Tambah Artikel yang lama masih menyimpan data dengan pesan "Artikel berhasil disimpan." Pada tab Network filter Fetch/XHR kosong, karena form ini memakai pengiriman halaman biasa, bukan Fetch.

![Gambar 11. CRUD Praktikum 10 tetap berjalan](dokumentasi/p12_11_crud_praktikum10_tetap_berjalan.png)

*Gambar 11. Form tambah artikel Praktikum 10 masih bekerja berdampingan dengan versi API.*

### 10.3 Skenario lain dan cara mengujinya

<!-- TODO: tambahkan foto untuk skenario 6, 7, 8, 9 dan PUT bila sempat -->

Skenario berikut dijalankan lewat langkah ini, dan hasilnya mengikuti alur kode di bagian 6.

- **Skenario 6, method tidak didukung.** Kirim method `OPTIONS` ke `/api/artikel.php` memakai Thunder Client atau Postman. Server membalas 405 dengan header `Allow: GET, POST, PUT, PATCH, DELETE`.
- **Skenario 7, database tidak tersedia.** Hentikan MySQL di XAMPP, lalu muat ulang `/api/artikel.php`. Statusnya 500 dengan pesan umum "Terjadi kesalahan pada server". Detail error hanya tercatat di log. Setelah itu MySQL dinyalakan kembali.
- **Skenario 8, fetch gagal jaringan.** Di DevTools tab Network centang **Offline**, lalu muat ulang halaman demo. Daftar menampilkan "Gagal memuat data: Failed to fetch".
- **Skenario 9, karakter HTML.** Tambahkan artikel berjudul `<b>tebal</b>`. Judul tampil apa adanya sebagai teks, karena `artikel-api.js` memakai `textContent`, bukan `innerHTML`.
- **PUT.** Klik **Ubah**, ganti judul, lalu **Simpan Perubahan**. Di Network muncul request `artikel.php?id=N` dengan method PUT dan status 200.

---

## 11. Kendala dan Solusi

**Kendala 1: `/api/artikel.php` menampilkan "404 - Modul atau halaman tidak ditemukan".**

![Gambar 12. 404 saat endpoint belum ada](dokumentasi/p12_12_kendala_endpoint_404.png)

*Gambar 12. Membuka `/api/artikel.php` sebelum file endpoint ada di folder project.*

Saat pertama dibuka, alamat endpoint tidak menghasilkan JSON, melainkan halaman 404 lengkap dengan menu aplikasi. Penyebabnya, file `api/artikel.php` belum ada di `C:\xampp\htdocs\lab10_php_oop`. Karena filenya tidak ditemukan, aturan `.htaccess` (`RewriteCond %{REQUEST_FILENAME} !-f`) mengalihkan permintaan ke `index.php`, dan router menjawab dengan halaman 404 buatannya. Solusinya: salin folder `api/` ke dalam project, lalu muat ulang. Setelah itu halaman berisi JSON seperti pada Gambar 1.

**Kendala 2: `/artikel/api-demo` juga 404.**

![Gambar 13. 404 saat route api-demo belum terdaftar](dokumentasi/p12_13_kendala_api_demo_404.png)

*Gambar 13. Request `api-demo` berstatus 404 di Network, dan menu Demo API belum ada di sidebar.*

Halaman demo menghasilkan 404 walaupun sudah login. Di sidebar belum ada menu Demo API, tanda bahwa `index.php` dan `sidebar.php` masih versi lama. Router memakai whitelist, jadi route `artikel/api-demo` yang belum terdaftar langsung dijawab 404. Solusinya: perbarui `index.php` (tambah route), `sidebar.php`, dan salin `module/artikel/api-demo.php`. Ini mengingatkan bahwa setiap halaman baru harus didaftarkan di whitelist router.

**Kendala 3: uji tanpa login tidak menghasilkan 401.**
Saat mengulang uji POST tanpa login, di Network sempat hanya terlihat status 200. Penyebab yang paling mungkin ada dua. Pertama, baris 200 itu adalah GET yang memuat ulang daftar, bukan POST. Kedua, session login masih aktif sehingga POST sebenarnya berhasil (201). Solusinya: logout lebih dulu atau memakai jendela Incognito (Ctrl+Shift+N), lalu perhatikan baris POST. Dari sini terlihat bahwa status 401 hanya muncul kalau memang tidak ada session login.

**Kendala 4: tampilan halaman demo belum rapi.**
Pada beberapa foto awal, tombol **Batal** muncul terus padahal seharusnya tersembunyi saat mode tambah, dan artikel tidak berbingkai. Penyebabnya `assets/style.css` yang dipakai browser belum versi terbaru (file belum ditimpa atau masih tersimpan di cache). Aturan `[hidden] { display: none !important; }` ada di CSS baru, karena kelas `.btn` mengatur `display` sehingga atribut `hidden` saja tidak cukup. Solusinya: menimpa `style.css` dengan versi baru dan menekan **Ctrl+F5**. Foto-foto terakhir (Gambar 5 sampai 7) sudah menampilkan artikel berbingkai dan tombol yang rapi.

**Kendala yang diantisipasi sejak awal.**

- *Properti `$conn` bersifat `protected`.* Endpoint tidak boleh mengaksesnya langsung. Solusinya memakai method publik `Database` yang sudah ada, ditambah `lastInsertId()`.
- *API tidak boleh mengalihkan ke halaman login.* Redirect HTML tidak berguna bagi JavaScript. Solusinya endpoint menjawab 401 dalam bentuk JSON, dan JavaScript menampilkan pesannya.
- *Request tulis dengan cookie session rentan CSRF.* Solusinya token CSRF acak per session yang wajib dikirim di header `X-CSRF-Token`.
- *`id` dari MySQLi berupa teks.* Solusinya diubah ke angka dengan `(int)` sebelum dijadikan JSON.

---

## 12. Jawaban Pertanyaan Pemahaman

**1. Apa perbedaan API dan REST API?**
API adalah istilah umum untuk antarmuka yang memungkinkan satu perangkat lunak berkomunikasi dengan perangkat lunak lain. REST API adalah salah satu gaya perancangannya: data dipandang sebagai resource dengan alamat tersendiri (misalnya `/api/artikel`), dan operasinya dinyatakan lewat method HTTP seperti GET, POST, PUT, dan DELETE. Jadi semua REST API adalah API, tetapi tidak semua API mengikuti gaya REST.

**2. Apa fungsi endpoint?**
Endpoint adalah alamat tempat resource bisa diakses dan menerima request. Di project ini, `/lab10_php_oop/api/artikel.php` adalah endpoint untuk resource artikel. Client mengirim request ke alamat itu, dan server membalas dengan data atau status.

**3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.**
GET membaca data dan tidak mengubah apa pun, misalnya mengambil daftar artikel. POST membuat data baru, misalnya menambah artikel, dan berhasil dengan status 201. PUT mengganti seluruh resource, sehingga judul dan isi sama-sama harus dikirim. PATCH hanya mengubah sebagian, misalnya judul saja. DELETE menghapus resource yang ditunjuk lewat `?id=`.

**4. Mengapa API sering menggunakan JSON?**
JSON berupa teks sehingga mudah dikirim lewat HTTP, ringkas, dan mudah dibaca manusia. Hampir semua bahasa pemrograman bisa membuat dan membacanya. Di JavaScript, JSON langsung bisa menjadi objek lewat `response.json()`, dan di PHP lewat `json_decode()` dan `json_encode()`.

**5. Apa perbedaan request body JSON dengan form-urlencoded?**
Form biasa mengirim `judul=abc&isi=xyz` (form-urlencoded), yang di PHP otomatis masuk ke `$_POST`. Body JSON dikirim sebagai teks `{"judul":"abc","isi":"xyz"}` dengan header `Content-Type: application/json`, dan **tidak** masuk ke `$_POST`. Di `artikel.php`, body harus dibaca dari `php://input` lalu diurai dengan `json_decode()`. JSON mampu membawa struktur bertingkat dan tipe data (angka, boolean, array), sedangkan form-urlencoded hanya pasangan teks.

**6. Mengapa `response.ok` perlu diperiksa sebelum memproses Fetch?**
`fetch` hanya gagal (melempar error) kalau jaringan bermasalah. Respons 400, 401, 404, atau 500 tetap dianggap berhasil diterima. Tanpa memeriksa `response.ok`, balasan error bisa diproses seperti data normal. Dengan memeriksanya, error dari server ditangani di blok `catch`, dan pesannya bisa ditampilkan di halaman, seperti kotak merah pada Gambar 7 dan 8.

**7. Apa fungsi `JSON.stringify()` dan `response.json()`?**
`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON, dipakai saat mengirim data di body request (`body: JSON.stringify(payload)`). `response.json()` membaca body balasan dan mengubah teks JSON menjadi objek JavaScript, dipakai saat menerima data. Yang pertama untuk mengirim, yang kedua untuk menerima.

**8. Mengapa POST harus divalidasi di server?**
Validasi di browser (atribut `required`, pengecekan JavaScript) hanya membantu pengguna dan bisa dilewati, misalnya dengan Postman atau mengubah kode lewat DevTools. Server adalah satu-satunya bagian yang tidak bisa dikendalikan pengguna, jadi pengecekan judul dan isi kosong, panjang judul, dan format JSON harus dilakukan di `artikel.php` sebelum data disimpan. Pada Gambar 7, penolakan 400 datang dari server.

**9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?**
Browser mengirim cookie otomatis ke server setiap ada request, termasuk request yang dipicu situs lain. Penyerang bisa membuat halaman yang diam-diam mengirim POST atau DELETE ke endpoint ini, dan karena cookie session korban ikut terkirim, server mengira itu permintaan sah. Token CSRF mencegahnya: token acak hanya diketahui halaman milik aplikasi, dan situs lain tidak bisa membacanya. Request tanpa token yang cocok ditolak dengan 403.

**10. Apa perbedaan status 401, 403, 404, dan 500?**
401 Unauthorized berarti client belum terautentikasi, misalnya POST tanpa login (Gambar 8). 403 Forbidden berarti server memahami request tetapi menolaknya, misalnya token CSRF tidak cocok. 404 Not Found berarti resource atau alamat tidak ada, misalnya artikel dengan ID yang tidak ditemukan. 500 Internal Server Error berarti ada kesalahan di sisi server, misalnya database mati. Dua yang pertama soal hak akses, 404 soal keberadaan, dan 500 soal kegagalan server.

---

## 13. Kesimpulan

Aplikasi Praktikum 10 dan 11 berhasil dikembangkan dengan REST API tanpa membuat aplikasi baru. Endpoint `api/artikel.php` melayani GET, POST, PUT, PATCH, dan DELETE dengan respons JSON dan status HTTP yang sesuai. JavaScript Fetch menampilkan daftar artikel dan mengirim data tanpa memuat ulang halaman, lengkap dengan keadaan loading, kosong, dan error. Hasil pengujian pada Gambar 1 sampai 11 menunjukkan GET menghasilkan 200, POST yang valid menghasilkan 201, input kosong ditolak dengan 400, dan POST tanpa login ditolak dengan 401. Fitur login dan CRUD dari praktikum sebelumnya tetap berjalan.

Dari praktikum ini saya belajar bahwa API untuk JavaScript berbeda dari halaman untuk manusia. Kesalahan harus dijawab dengan status dan JSON, bukan redirect ke halaman HTML. Keamanan juga harus dipikirkan di sisi server: validasi input, pembatasan akses untuk request tulis, token CSRF karena memakai cookie session, dan tidak menampilkan detail error database kepada client. Selain itu, `fetch` tidak otomatis gagal pada status 4xx dan 5xx, jadi `response.ok` harus diperiksa. Dua kendala yang saya temui di awal (404 pada endpoint dan route demo) sama-sama berasal dari file yang belum terpasang atau belum terdaftar di router.

Pengembangan lanjutan yang masuk akal: membatasi ubah dan hapus hanya untuk pemilik artikel, menambah pagination pada GET, dan membuat dokumentasi endpoint otomatis.

---

## 14. Referensi

- Modul Praktikum 10, 11, dan 12 Pemrograman Web.
- MDN Web Docs, Using the Fetch API: https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch
- MDN Web Docs, HTTP request methods: https://developer.mozilla.org/en-US/docs/Web/HTTP/Reference/Methods
- PHP Manual, `json_encode()`: https://www.php.net/manual/en/function.json-encode.php
- PHP Manual, `json_decode()`: https://www.php.net/manual/en/function.json-decode.php
- PHP Manual, MySQLi prepared statements: https://www.php.net/manual/en/mysqli.quickstart.preparedstatements.php
- Fielding, R. T. (2000). *Architectural Styles and the Design of Network-based Software Architectures*.
