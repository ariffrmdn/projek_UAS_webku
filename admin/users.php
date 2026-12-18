
<?php
require_once __DIR__ . "/../includes/auth.php";
hanya_role("admin");

$db = new Database();

$users = $db->sql(
    "SELECT id, nama, username, role, created_at
     FROM users
     ORDER BY id DESC"
);

$judul_halaman = "Kelola Pengguna";
require_once __DIR__ . "/../includes/header.php";
?>

<section class="welcome">
    <div>
        <p class="eyebrow">AREA ADMIN</p>
        <h1>Kelola Pengguna</h1>
        <p class="muted">
            Kelola akun Admin, Pengelola, dan User WEBKU.
        </p>
    </div>

    <a class="button" href="<?= BASE_URL ?>/admin/tambah.php">
        + Tambah Akun
    </a>
</section>

<section class="panel">

    <div class="section-heading">
        <div>
            <p class="eyebrow">DATA AKUN</p>
            <h2>Daftar Pengguna</h2>
        </div>
        <span><?= count($users) ?> akun terdaftar</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NAMA</th>
                    <th>USERNAME</th>
                    <th>ROLE</th>
                    <th>TERDAFTAR</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>

            <?php if (count($users) === 0): ?>
                <tr>
                    <td colspan="5">Belum ada pengguna.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($users as $u): ?>

                <tr>
                    <td><?= h($u["nama"]) ?></td>
                    <td><?= h($u["username"]) ?></td>
                    <td><?= h(ucfirst($u["role"])) ?></td>
                    <td><?= h($u["created_at"] ?? "-") ?></td>

                    <td>
                        <a href="<?= BASE_URL ?>/admin/edit.php?id=<?= (int)$u["id"] ?>">
                            Edit
                        </a>

                        <?php if ((int)$u["id"] !== (int)$_SESSION["id"]): ?>
                            |
                            <form method="POST"
                                  action="<?= BASE_URL ?>/admin/hapus.php"
                                  style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                <input type="hidden"
                                       name="id"
                                       value="<?= (int)$u["id"] ?>">

                                <button type="submit"
                                        class="text-link"
                                        style="color:#dc2626;background:none;border:none;cursor:pointer">
                                    Hapus
                                </button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>
    </div>

</section>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
