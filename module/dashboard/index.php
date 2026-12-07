<?php $user = Auth::user(); ?>
<div class="judul-bar"><h2>Dashboard</h2></div>

<div class="card sambutan">
    <h3>Selamat datang, <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</h3>
    <p>Kamu sedang login sebagai <span class="badge"><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></p>
</div>

<div class="grid">
    <div class="card info">
        <span class="label">Nama</span>
        <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>
    </div>
    <div class="card info">
        <span class="label">Email</span>
        <strong><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></strong>
    </div>
    <div class="card info">
        <span class="label">Role</span>
        <strong><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></strong>
    </div>
</div>

<div class="grid">
    <a class="menu-cepat" href="/lab10_php_oop/artikel/index">Daftar Artikel<span>Lihat, ubah, dan hapus artikel</span></a>
    <a class="menu-cepat" href="/lab10_php_oop/artikel/tambah">Tambah Artikel<span>Tulis artikel baru</span></a>
    <a class="menu-cepat" href="/lab10_php_oop/profil/index">Profil<span>Data akun kamu</span></a>
</div>

<a class="btn btn-danger" href="/lab10_php_oop/auth/logout">Logout</a>
