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