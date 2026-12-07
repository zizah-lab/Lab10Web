<?php
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $db = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = [
                "id" => (int) $user["id"],
                "nama" => $user["nama"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];
            header("Location: /lab10_php_oop/dashboard/index");
            exit;
        } else {
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<div class="card kecil">
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
<div class="alert <?= strpos($pesan, 'berhasil') !== false ? 'ok' : 'err' ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>

<form method="post">
    <p>
        <label>Email</label><br>
        <input type="email" name="email" required>
    </p>
    <p>
        <label>Password</label><br>
        <input type="password" name="password" required>
    </p>
    <button type="submit">Login</button>
</form>

<p class="alt"><a href="/lab10_php_oop/auth/register">Belum punya akun? Registrasi</a></p>
</div>
