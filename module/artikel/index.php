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