
<?php
require_once __DIR__ . "/../includes/auth.php";
hanya_role("admin");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/admin/users.php");
    exit;
}

$db = new Database();

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    flash("ID pengguna tidak valid.", "error");
    header("Location: " . BASE_URL . "/admin/users.php");
    exit;
}

if ($id === (int)$_SESSION["id"]) {
    flash("Kamu tidak bisa menghapus akun sendiri.", "error");
    header("Location: " . BASE_URL . "/admin/users.php");
    exit;
}

$user = $db->get(
    "SELECT id FROM users WHERE id = ?",
    [$id]
);

if (!$user) {
    flash("Pengguna tidak ditemukan.", "error");
} else {
    $db->execute(
        "DELETE FROM users WHERE id = ?",
        [$id]
    );

    flash("Akun pengguna berhasil dihapus.");
}

header("Location: " . BASE_URL . "/admin/users.php");
exit;
