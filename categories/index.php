<?php
require_once __DIR__ . "/../includes/auth.php";
wajib_login();
$db = new Database();
$id = (int)$_SESSION["id"];
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    if ($nama === "") $error = "Nama kategori wajib diisi.";
    else {
        $exists = $db->get("SELECT id FROM categories WHERE user_id=? AND nama=?", [$id,$nama]);
        if ($exists) $error = "Kategori itu sudah ada.";
        else { $db->insert("categories", ["user_id"=>$id,"nama"=>$nama]); flash("Kategori ditambahkan."); header("Location: " . BASE_URL . "/categories/index.php"); exit; }
    }
}
$categories = $db->sql("SELECT c.id,c.nama,COUNT(t.id) jumlah FROM categories c LEFT JOIN tasks t ON t.category_id=c.id AND t.user_id=? WHERE c.user_id=? GROUP BY c.id,c.nama ORDER BY c.nama", [$id,$id]);
$judul_halaman = "Kategori"; require_once __DIR__ . "/../includes/header.php";
?>
<section class="welcome"><div><p class="eyebrow">PENGELOMPOKAN</p><h1>Kategori tugas</h1><p class="muted">Buat kelompok sederhana agar catatan lebih mudah dicari.</p></div></section>
<div class="form-card" style="margin-bottom:22px"><?php if($error): ?><div class="flash flash-error"><?= h($error) ?></div><?php endif; ?><form method="post"><div class="field"><label>Nama kategori</label><input name="nama" placeholder="Contoh: Kuliah, Pribadi, Organisasi" required></div><div class="form-actions"><button class="button">Tambah kategori</button></div></form></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>KATEGORI</th><th>JUMLAH TUGAS</th><th>AKSI</th></tr></thead><tbody><?php foreach($categories as $c): ?><tr><td><?= h($c["nama"]) ?></td><td><?= (int)$c["jumlah"] ?></td><td class="actions"><a class="danger" href="<?= BASE_URL ?>/categories/hapus.php?id=<?= (int)$c["id"] ?>" onclick="return confirm('Hapus kategori? Tugasnya tetap tersimpan.')">Hapus</a></td></tr><?php endforeach; ?><?php if(!$categories): ?><tr><td colspan="3">Belum ada kategori pribadi.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
