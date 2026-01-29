<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

/* =======================
   AMBIL DATA SOSMED
======================= */
$rows = [];
if (!empty($db_available)) {
    $res = $mysqli->query("SELECT id, judul, icon, link FROM sosmed ORDER BY id ASC");
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
}

/* =======================
   FLASH MESSAGE
======================= */
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

/* =======================
   PATH ICON
======================= */
// use lowercase path to public so frontend can access it
$icon_url = '/pkl/pp/public/img/sosmed/';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Sosmed</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item">
            <a href="../admin/index.php">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Sosmed</li>
    </ol>

    <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($flash) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
            <div>
                <i class="fas fa-address-book me-1"></i> Daftar Sosmed
            </div>
                <a href="tambah.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Sosmed
                </a>
        </div>

        <div class="card-body">

            <style>
                .sosmed-thumb{
                    width:50px;
                    height:50px;
                    object-fit:contain;
                    border-radius:10px;
                    border:1px solid #e9ecef;
                    padding:5px;
                    background:#fff;
                }
                .placeholder-icon{
                    width:50px;
                    height:50px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:#f8f9fa;
                    border-radius:10px;
                    border:1px dashed #dee2e6;
                    color:#adb5bd;
                    font-size:18px;
                }
            </style>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th width="90" class="text-center">Icon</th>
                            <th>Nama Sosmed</th>
                            <th>Link URL</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Belum ada data sosmed.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($rows as $i => $r): ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1 ?></td>

                                    <td class="text-center">
                                        <?php if (!empty($r['icon']) && preg_match('/fa-/', $r['icon'])): ?>
                                            <div class="placeholder-icon" title="FontAwesome">
                                                <i class="<?= htmlspecialchars($r['icon']) ?> text-dark"></i>
                                            </div>
                                        <?php elseif (!empty($r['icon'])): ?>
                                            <img
                                                src="<?= $icon_url . htmlspecialchars($r['icon']) ?>"
                                                alt="<?= htmlspecialchars($r['judul']) ?>"
                                                class="sosmed-thumb">
                                        <?php else: ?>
                                            <div class="placeholder-icon" title="Belum ada icon">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <strong><?= htmlspecialchars($r['judul']) ?></strong>
                                    </td>

                                    <td>
                                        <a href="<?= htmlspecialchars($r['link']) ?>" target="_blank">
                                            <?= htmlspecialchars($r['link']) ?>
                                        </a>
                                    </td>

                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $r['id'] ?>"
                                           class="btn btn-warning btn-sm text-white me-1"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="hapus.php?id=<?= $r['id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Hapus data ini?')"
                                           title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
