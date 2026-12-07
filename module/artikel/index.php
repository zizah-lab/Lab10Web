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
<div class="judul-bar">
    <h2>Daftar Artikel</h2>
    <a class="btn btn-primary" href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a>
</div>
<?php if ($pesan !== ""): ?>
<div class="alert <?= strpos($pesan, 'berhasil') !== false ? 'ok' : 'err' ?>"><?= e($pesan) ?></div>
<?php endif; ?>
<div class="tabel-wrap">
<table class="tabel">
    <tr><th>ID</th><th>Judul</th><th>Aksi</th></tr>
    <?php foreach ($daftar as $a): ?>
    <tr>
        <td><?= e($a["id"]) ?></td>
        <td><?= e($a["judul"]) ?></td>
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
    </tr>
    <?php endforeach; ?>
    <?php if (!$daftar): ?>
    <tr><td colspan="3" class="kosong">Belum ada artikel.</td></tr>
    <?php endif; ?>
</table>
</div>