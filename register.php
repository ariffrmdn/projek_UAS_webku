<?php
require_once __DIR__ . "/includes/auth.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    if ($nama === "" || $username === "" || strlen($password) < 8) {
        $error = "Lengkapi nama dan username. Password minimal 8 karakter.";
    } else {
        $db = new Database();
        if ($db->get("SELECT id FROM users WHERE username = ?", [$username])) {
            $error = "Username sudah digunakan.";
        } else {
            $db->insert("users", ["nama"=>$nama, "username"=>$username, "password"=>password_hash($password, PASSWORD_DEFAULT), "role"=>"user"]);
            flash("Akun berhasil dibuat. Silakan masuk.");
            header("Location: " . BASE_URL . "/login.php");
            exit;
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Buat Akun · WEBKU</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css"></head><body class="auth-page"><div class="auth-card">
<a class="auth-brand" href="<?= BASE_URL ?>"><span class="brand-mark">W</span><strong>WEBKU</strong></a><h1>Buat ruangmu.</h1><p>Daftar untuk mulai mengatur tugas pribadi.</p><?php if($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?>
<form method="post"><div class="field"><label>Nama lengkap</label><input name="nama" required></div><div class="field"><label>Username</label><input name="username" required></div><div class="field"><label>Password (minimal 8 karakter)</label><input type="password" name="password" minlength="8" required></div><button class="button">Buat akun →</button></form><div class="auth-foot">Sudah punya akun? <a href="<?= BASE_URL ?>/login.php">Masuk</a></div></div></body></html>
