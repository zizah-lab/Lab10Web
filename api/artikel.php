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
