
<?php
require_once __DIR__ . "/../includes/auth.php";
hanya_role("admin");

$db = new Database();

$id = (int)($_GET["id"] ?? 0);

$user = $db->get(
    "SELECT * FROM users WHERE id = ?",
    [$id]
);

if (!$user) {
    flash("Pengguna tidak ditemukan.", "error");
    header("Location: " . BASE_URL . "/admin/users.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $role = $_POST["role"] ?? "";
    $password = $_POST["password"] ?? "";

    if ($nama === "" || $username === "") {
        $error = "Nama dan username wajib diisi.";

    } elseif (!in_array($role, ["admin", "pengelola", "user"], true)) {
        $error = "Role tidak valid.";

    } elseif ($id === (int)$_SESSION["id"] && $role !== "admin") {
        $error = "Role akun Admin yang sedang login tidak boleh diubah.";

    } elseif ($password !== "" && strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";

    } else {

        $cek = $db->get(
            "SELECT id FROM users WHERE username = ? AND id != ?",
            [$username, $id]
        );

        if ($cek) {
            $error = "Username sudah digunakan.";

        } else {

            $data = [
                "nama" => $nama,
                "username" => $username,
                "role" => $role
            ];

            if ($password !== "") {
                $data["password"] = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );
            }

            $set = [];
            $params = [];

            foreach ($data as $key => $value) {
                $set[] = "$key = ?";
                $params[] = $value;
            }

            $params[] = $id;

            $db->execute(
                "UPDATE users SET " . implode(", ", $set) . " WHERE id = ?",
                $params
            );

            flash("Data pengguna berhasil diperbarui.");

            header("Location: " . BASE_URL . "/admin/users.php");
            exit;
        }
    }
}

$judul_halaman = "Edit Pengguna";
require_once __DIR__ . "/../includes/header.php";
?>

<section class="welcome">
    <div>
        <p class="eyebrow">AREA ADMIN</p>
        <h1>Edit Pengguna</h1>
        <p class="muted">Perbarui informasi akun WEBKU.</p>
    </div>
</section>

<section class="panel">

    <?php if ($error !== ""): ?>
        <div class="flash flash-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="field">
            <label>Nama</label>
            <input type="text" name="nama" required
                   value="<?= h($_POST["nama"] ?? $user["nama"]) ?>">
        </div>

        <div class="field">
            <label>Username</label>
            <input type="text" name="username" required
                   value="<?= h($_POST["username"] ?? $user["username"]) ?>">
        </div>

        <div class="field">
            <label>Role</label>
            <select name="role" required>
                <?php foreach (["admin", "pengelola", "user"] as $r): ?>
                    <option value="<?= h($r) ?>"
                        <?= ($_POST["role"] ?? $user["role"]) === $r ? "selected" : "" ?>>
                        <?= h(ucfirst($r)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label>Password Baru</label>
            <input type="password" name="password" minlength="8">
            <small>Kosongkan jika tidak ingin mengganti password.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="button">Simpan Perubahan</button>
            <a href="<?= BASE_URL ?>/admin/users.php" class="button button-light">Kembali</a>
        </div>

    </form>

</section>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
