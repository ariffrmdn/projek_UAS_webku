<?php
require_once __DIR__ . "/includes/auth.php";
$db = new Database();
$total = $db->get("SELECT COUNT(*) jumlah FROM users");
if ((int)$total["jumlah"] > 0) die("Akun sudah ada. Hapus file setup_admin.php demi keamanan.");
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    if (!$nama || !$username || strlen($password) < 8) $error = "Isi semua kolom. Password minimal 8 karakter.";
    else {
        $db->insert("users", ["nama"=>$nama,"username"=>$username,"password"=>password_hash($password,PASSWORD_DEFAULT),"role"=>"admin"]);
        echo "Admin berhasil dibuat. Sekarang login melalui <a href='".BASE_URL."/login.php'>login.php</a>. Hapus file setup_admin.php dari folder proyek.";
        exit;
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Setup Admin</title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css"></head><body class="auth-page"><div class="auth-card"><h1>Buat admin pertama</h1><p>Halaman ini hanya bisa digunakan saat database belum memiliki akun.</p><?php if($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?><form method="post"><div class="field"><label>Nama</label><input name="nama" required></div><div class="field"><label>Username</label><input name="username" required></div><div class="field"><label>Password minimal 8 karakter</label><input type="password" name="password" minlength="8" required></div><button class="button">Buat admin</button></form></div></body></html>
