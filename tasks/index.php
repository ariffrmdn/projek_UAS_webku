<?php
require_once __DIR__ . "/../includes/auth.php";
wajib_login();
$db = new Database();
$id = (int)$_SESSION["id"];
$tugas = $db->sql("SELECT t.*, c.nama AS kategori FROM tasks t LEFT JOIN categories c ON c.id=t.category_id WHERE t.user_id=? ORDER BY (t.deadline IS NULL),t.deadline ASC,t.id DESC", [$id]);
$judul_halaman = "Daftar Tugas";
require_once __DIR__ . "/../includes/header.php";
?>
<section class="welcome"><div><p class="eyebrow">RUANG KERJAMU</p><h1>Daftar tugas</h1><p class="muted">Semua yang perlu kamu selesaikan, tersusun di satu tempat.</p></div><a class="button" href="<?= BASE_URL ?>/tasks/tambah.php">+ Tambah tugas</a></section>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>TUGAS</th><th>KATEGORI</th><th>DEADLINE</th><th>PRIORITAS</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
<?php foreach($tugas as $t): ?><tr><td><strong><?= h($t["judul"]) ?></strong></td><td><?= h($t["kategori"] ?? "Umum") ?></td><td><?= h($t["deadline"] ?: "—") ?></td><td><?= h(ucfirst($t["prioritas"])) ?></td><td><span class="status status-<?= h($t["status"]) ?>"><?= h(ucfirst($t["status"])) ?></span></td><td class="actions"><a href="<?= BASE_URL ?>/tasks/edit.php?id=<?= (int)$t["id"] ?>">Edit</a><a class="danger" href="<?= BASE_URL ?>/tasks/hapus.php?id=<?= (int)$t["id"] ?>" onclick="return confirm('Hapus tugas ini?')">Hapus</a></td></tr><?php endforeach; ?>
<?php if(!$tugas): ?><tr><td colspan="6">Belum ada tugas. Klik Tambah tugas untuk memulai.</td></tr><?php endif; ?></tbody></table></div></section>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
