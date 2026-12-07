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
    echo "<div class="judul-bar"><h2>Ubah Artikel</h2></div><p>Artikel tidak ditemukan.</p>";
    return;
}

$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul", "text", [], ["required" => true, "default" => $artikel["judul"]]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true, "default" => $artikel["isi"]]);
?>
<div class="judul-bar"><h2>Ubah Artikel</h2></div>
<?php if ($pesan !== ""): ?>
<div class="alert <?= strpos($pesan, 'berhasil') !== false ? 'ok' : 'err' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<div class="card"><?php $form->displayForm(); ?></div>