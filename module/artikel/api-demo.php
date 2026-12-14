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
