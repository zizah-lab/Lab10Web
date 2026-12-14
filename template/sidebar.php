<?php $rk = $routeKey ?? ""; ?>
<nav>
<?php if (Auth::check()): ?>
    <a href="/lab10_php_oop/dashboard/index"<?= $rk === "dashboard/index" ? ' class="aktif"' : '' ?>>Dashboard</a>
    <a href="/lab10_php_oop/artikel/index"<?= $rk === "artikel/index" ? ' class="aktif"' : '' ?>>Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/tambah"<?= $rk === "artikel/tambah" ? ' class="aktif"' : '' ?>>Tambah Artikel</a>
    <a href="/lab10_php_oop/artikel/api-demo"<?= $rk === "artikel/api-demo" ? ' class="aktif"' : '' ?>>Demo API</a>
    <a href="/lab10_php_oop/profil/index"<?= $rk === "profil/index" ? ' class="aktif"' : '' ?>>Profil</a>
    <a href="/lab10_php_oop/auth/logout">Logout</a>
<?php else: ?>
    <a href="/lab10_php_oop/artikel/index"<?= $rk === "artikel/index" ? ' class="aktif"' : '' ?>>Daftar Artikel</a>
    <a href="/lab10_php_oop/artikel/api-demo"<?= $rk === "artikel/api-demo" ? ' class="aktif"' : '' ?>>Demo API</a>
    <a href="/lab10_php_oop/auth/login"<?= $rk === "auth/login" ? ' class="aktif"' : '' ?>>Login</a>
    <a href="/lab10_php_oop/auth/register"<?= $rk === "auth/register" ? ' class="aktif"' : '' ?>>Registrasi</a>
<?php endif; ?>
</nav>
