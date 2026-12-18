<?php
require_once __DIR__ . "/../includes/auth.php";
wajib_login();
$db = new Database();
$db->execute("DELETE FROM tasks WHERE id=? AND user_id=?", [(int)($_GET["id"] ?? 0),(int)$_SESSION["id"]]);
flash("Tugas berhasil dihapus.");
header("Location: " . BASE_URL . "/tasks/index.php");
exit;
