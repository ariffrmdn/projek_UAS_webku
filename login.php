<?php
require_once __DIR__ . "/includes/auth.php";
if (!empty($_SESSION["id"])) {
    header("Location: " . BASE_URL . "/dashboard.php");
    exit;
}
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $user = $db = new Database();
    $akun = $db->get("SELECT id,nama,username,password,role FROM users WHERE username = ?", [$username]);
    if ($akun && password_verify($password, $akun["password"])) {
        session_regenerate_id(true);
        $_SESSION["id"] = $akun["id"];
        $_SESSION["nama"] = $akun["nama"];
        $_SESSION["username"] = $akun["username"];
        $_SESSION["role"] = $akun["role"];
        header("Location: " . BASE_URL . "/dashboard.php");
        exit;
    }
    $error = "Username atau password belum tepat.";
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk · WEBKU</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css"></head>
<body class="auth-page"><div class="auth-card">
<a class="auth-brand" href="<?= BASE_URL ?>"><span class="brand-mark">W</span><span><strong>WEBKU</strong><small style="display:block;color:#7c8982;font-size:10px;letter-spacing:2px">RUANG KERJAMU</small></span></a>
<h1>Selamat datang.</h1><p>Masuk dan atur tugasmu dengan lebih tenang.</p>
<?php if ($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?>
<form method="post"><div class="field"><label>Username</label><input name="username" required autocomplete="username"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="button" type="submit">Masuk ke WEBKU →</button></form>
<div class="auth-foot">Belum punya akun? <a href="<?= BASE_URL ?>/register.php">Buat akun</a></div>
</div></body></html>
