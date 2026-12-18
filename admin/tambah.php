
<?php
require_once __DIR__ . "/../includes/auth.php";

hanya_role("admin");

$db = new Database();

wajib_login();
hanya_role("admin");

$db = new Database();

$error = "";
$berhasil = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    // Validasi input
    if ($nama == "" || $username == "" || $password == "") {
        $error = "Semua data wajib diisi.";

    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";

    } elseif (!in_array($role, ["pengelola", "user"])) {
        $error = "Role tidak valid.";

    } else {

        // Cek username sudah digunakan atau belum
        $cek = $db->get(
            "SELECT id FROM users WHERE username = ?",
            [$username]
        );

        if ($cek) {
            $error = "Username sudah digunakan. Silakan pilih username lain.";

        } else {

            // Hash password agar aman
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Simpan akun ke database
            $data = [
                "nama" => $nama,
                "username" => $username,
                "password" => $password_hash,
                "role" => $role
            ];

            if ($db->insert("users", $data)) {
                $berhasil = "Akun " . ucfirst($role) . " berhasil dibuat!";
            } else {
                $error = "Gagal membuat akun.";
            }
        }
    }
}

$judul_halaman = "Tambah Pengguna";

require_once __DIR__ . "/../includes/header.php";
?>

<section class="welcome">
    <div>
        <p class="eyebrow">AREA ADMIN</p>
        <h1>Tambah Pengguna</h1>
        <p class="muted">
            Buat akun Pengelola atau User baru di WEBKU.
        </p>
    </div>
</section>

<section class="panel">

    <?php if ($error != ""): ?>
        <div class="flash flash-error">
            <?= h($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($berhasil != ""): ?>
        <div class="flash">
            <?= h($berhasil) ?>
        </div>

        <p>
            <a class="button" href="<?= BASE_URL ?>/admin/users.php">
                Kembali ke Kelola Pengguna
            </a>
        </p>
    <?php endif; ?>

    <form method="POST">

        <div class="field">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                required
                value="<?= h($_POST["nama"] ?? "") ?>"
            >
        </div>

        <div class="field">
            <label>Username</label>
            <input
                type="text"
                name="username"
                required
                value="<?= h($_POST["username"] ?? "") ?>"
            >
        </div>

        <div class="field">
            <label>Password</label>
            <input
                type="password"
                name="password"
                required
                minlength="8"
            >
            <small>Password minimal 8 karakter.</small>
        </div>

        <div class="field">
            <label>Role Pengguna</label>

            <select name="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="pengelola">Pengelola</option>
                <option value="user">User</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="button">
                Buat Akun
            </button>

            <a
                href="<?= BASE_URL ?>/admin/users.php"
                class="button button-light"
            >
                Kembali
            </a>
        </div>

    </form>

</section>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
