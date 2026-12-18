<?php
require_once __DIR__ . "/../includes/auth.php";
wajib_login();
$db = new Database();
$id = (int)$_SESSION["id"];
$categories = $db->sql("SELECT id,nama FROM categories WHERE user_id=? OR user_id IS NULL ORDER BY nama", [$id]);
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    if ($judul === "") $error = "Judul tugas wajib diisi.";
    else {
        $cat = $_POST["category_id"] ?? "";
        $db->insert("tasks", ["user_id"=>$id,"category_id"=>$cat !== "" ? (int)$cat : null,"judul"=>$judul,"deskripsi"=>trim($_POST["deskripsi"] ?? ""),"deadline"=>($_POST["deadline"] ?? "") ?: null,"prioritas"=>$_POST["prioritas"] ?? "sedang","status"=>$_POST["status"] ?? "belum"]);
        flash("Tugas berhasil ditambahkan.");
        header("Location: " . BASE_URL . "/tasks/index.php"); exit;
    }
}
$judul_halaman = "Tambah Tugas"; require_once __DIR__ . "/../includes/header.php";
?>
<section class="welcome"><div><p class="eyebrow">CATATAN BARU</p><h1>Tambah tugas</h1><p class="muted">Tuliskan hal yang ingin kamu selesaikan.</p></div></section>
<div class="form-card"><?php if($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?><form method="post"><div class="form-grid">
<div class="field full"><label>Judul tugas *</label><input name="judul" required maxlength="180"></div>
<div class="field full"><label>Deskripsi</label><textarea name="deskripsi"></textarea></div>
<div class="field"><label>Kategori</label><select name="category_id"><option value="">Tanpa kategori</option><?php foreach($categories as $c): ?><option value="<?= (int)$c["id"] ?>"><?= h($c["nama"]) ?></option><?php endforeach; ?></select></div>
<div class="field"><label>Deadline</label><input type="date" name="deadline"></div>
<div class="field"><label>Prioritas</label><select name="prioritas"><option value="rendah">Rendah</option><option value="sedang" selected>Sedang</option><option value="tinggi">Tinggi</option></select></div>
<div class="field"><label>Status</label><select name="status"><option value="belum">Belum</option><option value="proses">Proses</option><option value="selesai">Selesai</option></select></div>
</div><div class="form-actions"><button class="button">Simpan tugas</button><a class="button button-light" href="<?= BASE_URL ?>/tasks/index.php">Batal</a></div></form></div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
