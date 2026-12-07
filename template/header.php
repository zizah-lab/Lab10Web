<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<link rel="stylesheet" href="/lab10_php_oop/assets/style.css">
</head>
<body>
<header>
    <div class="bar">
        <h1>Aplikasi Modular PHP</h1>
        <?php if (Auth::check()): $u = Auth::user(); ?>
        <div class="user">
            <?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?>
            <span class="badge"><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></span>
        </div>
        <?php endif; ?>
    </div>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
