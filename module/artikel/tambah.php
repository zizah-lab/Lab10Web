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
<div class="judul-bar"><h2>Tambah Artikel</h2></div>
<?php if ($pesan !== ""): ?>
<div class="alert <?= strpos($pesan, 'berhasil') !== false ? 'ok' : 'err' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<div class="card"><?php $form->displayForm(); ?></div>