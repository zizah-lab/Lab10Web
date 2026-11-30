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
