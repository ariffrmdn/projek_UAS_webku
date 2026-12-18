<?php
require_once __DIR__ . "/../includes/auth.php";
wajib_login();
$db = new Database();
$id = (int)$_SESSION["id"];
$taskId = (int)($_GET["id"] ?? 0);
$t = $db->get("SELECT * FROM tasks WHERE id=? AND user_id=?", [$taskId,$id]);
if (!$t) { flash("Tugas tidak ditemukan.", "error"); header("Location: " . BASE_URL . "/tasks/index.php"); exit; }
$categories = $db->sql("SELECT id,nama FROM categories WHERE user_id=? OR user_id IS NULL ORDER BY nama", [$id]);
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    if (!$judul) $error = "Judul tugas wajib diisi.";
    else {
        $cat = $_POST["category_id"] ?? "";
        $db->execute("UPDATE tasks SET category_id=?,judul=?,deskripsi=?,deadline=?,prioritas=?,status=? WHERE id=? AND user_id=?", [$cat !== "" ? (int)$cat : null,$judul,trim($_POST["deskripsi"] ?? ""),($_POST["deadline"] ?? "") ?: null,$_POST["prioritas"] ?? "sedang",$_POST["status"] ?? "belum",$taskId,$id]);
        flash("Tugas berhasil diperbarui."); header("Location: " . BASE_URL . "/tasks/index.php"); exit;
    }
}
$judul_halaman = "Edit Tugas"; require_once __DIR__ . "/../includes/header.php";
?>
<section class="welcome"><div><p class="eyebrow">PERBARUI CATATAN</p><h1>Edit tugas</h1></div></section><div class="form-card"><?php if($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?><form method="post"><div class="form-grid">
<div class="field full"><label>Judul tugas *</label><input name="judul" required value="<?= h($t["judul"]) ?>"></div><div class="field full"><label>Deskripsi</label><textarea name="deskripsi"><?= h($t["deskripsi"]) ?></textarea></div>
<div class="field"><label>Kategori</label><select name="category_id"><option value="">Tanpa kategori</option><?php foreach($categories as $c): ?><option value="<?= (int)$c["id"] ?>" <?= $t["category_id"]==$c["id"]?"selected":"" ?>><?= h($c["nama"]) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Deadline</label><input type="date" name="deadline" value="<?= h($t["deadline"]) ?>"></div>
<div class="field"><label>Prioritas</label><select name="prioritas"><?php foreach(["rendah","sedang","tinggi"] as $p): ?><option value="<?= $p ?>" <?= $t["prioritas"]===$p?"selected":"" ?>><?= ucfirst($p) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Status</label><select name="status"><?php foreach(["belum","proses","selesai"] as $s): ?><option value="<?= $s ?>" <?= $t["status"]===$s?"selected":"" ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></div>
</div><div class="form-actions"><button class="button">Simpan perubahan</button><a class="button button-light" href="<?= BASE_URL ?>/tasks/index.php">Batal</a></div></form></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
