<?php $user = Auth::user(); ?>
<div class="judul-bar"><h2>Profil</h2></div>
<div class="card">
    <dl class="profil">
        <dt>Nama</dt>
        <dd><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></dd>
        <dt>Email</dt>
        <dd><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></dd>
        <dt>Role</dt>
        <dd><span class="badge"><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></span></dd>
    </dl>
</div>
