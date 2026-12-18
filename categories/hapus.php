<?php
require_once __DIR__ . "/../includes/auth.php";
wajib_login();
$db = new Database();
$db->execute("UPDATE tasks SET category_id=NULL WHERE category_id=? AND user_id=?", [(int)($_GET["id"] ?? 0),(int)$_SESSION["id"]]);
$db->execute("DELETE FROM categories WHERE id=? AND user_id=?", [(int)($_GET["id"] ?? 0),(int)$_SESSION["id"]]);
flash("Kategori dihapus. Tugas tetap tersimpan.");
header("Location: " . BASE_URL . "/categories/index.php");
exit;
