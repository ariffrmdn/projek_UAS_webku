<?php
require_once __DIR__ . "/includes/auth.php";
wajib_login();
$db = new Database();
$id = (int)$_SESSION["id"];
$angka = $db->get("SELECT COUNT(*) total, COALESCE(SUM(status='selesai'),0) selesai, COALESCE(SUM(status='belum'),0) belum, COALESCE(SUM(status='proses'),0) proses FROM tasks WHERE user_id=?", [$id]);
$tugas = $db->sql("SELECT judul,deadline,prioritas,status FROM tasks WHERE user_id=? ORDER BY (deadline IS NULL),deadline ASC LIMIT 5", [$id]);
$judul_halaman = "Dashboard";
require_once __DIR__ . "/includes/header.php";
?>
<section class="welcome"><div><p class="eyebrow">DASHBOARD / RINGKASAN</p><h1>Halo, <?= h($_SESSION["nama"]) ?>.</h1><p class="muted">Pelan-pelan saja. Yang penting tahu apa yang perlu dikerjakan.</p></div><a class="button" href="<?= BASE_URL ?>/tasks/tambah.php">+ Tambah tugas</a></section>
<div class="role-note"><span class="role-dot"></span>Masuk sebagai <strong><?= h(ucfirst($_SESSION["role"])) ?></strong></div>
<section class="stats">
<article class="stat-card"><span>Total tugas</span><strong><?= (int)$angka["total"] ?></strong><small>Semua catatan tugasmu</small></article>
<article class="stat-card"><span>Belum dikerjakan</span><strong><?= (int)$angka["belum"] ?></strong><small>Menunggu dimulai</small></article>
<article class="stat-card"><span>Sedang dikerjakan</span><strong><?= (int)$angka["proses"] ?></strong><small>Dalam proses</small></article>
<article class="stat-card"><span>Selesai</span><strong><?= (int)$angka["selesai"] ?></strong><small>Sudah dituntaskan</small></article></section>
<section class="panel"><div class="section-heading"><div><p class="eyebrow">CATATAN TERBARU</p><h2>Tugasmu</h2></div><a class="text-link" href="<?= BASE_URL ?>/tasks/index.php">Lihat semua →</a></div>
<?php if(!$tugas): ?><div class="empty"><strong>Belum ada tugas.</strong><p>Tambahkan satu tugas kecil untuk memulai.</p></div><?php else: ?><div class="task-list"><?php foreach($tugas as $row): ?><div class="task-row"><div><strong><?= h($row["judul"]) ?></strong><small><?= $row["deadline"] ? "Deadline: ".h($row["deadline"]) : "Tanpa deadline" ?></small></div><span class="status status-<?= h($row["status"]) ?>"><?= h(ucfirst($row["status"])) ?></span></div><?php endforeach; ?></div><?php endif; ?></section>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
