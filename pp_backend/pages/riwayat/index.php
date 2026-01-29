<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

// fetch all riwayat
$rows = [];
if (isset($db_available) && $db_available) {
    $res = $mysqli->query("SELECT id, tahun, pekerjaan, deskripsi, created_at FROM riwayat ORDER BY created_at DESC");
    if ($res) {
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    }
}

// flash
$flash = $_SESSION['flash'] ?? null;
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Riwayat</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Riwayat</li>
    </ol>

    <?php if ($flash): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($flash); ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div><i class="fas fa-history me-1"></i> Daftar Riwayat</div>
            <a href="tambah.php" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle me-1"></i> Tambah Riwayat
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable">
                    <thead class="table-dark">
                        <tr>
                            <th style="width:60px;">No</th>
                            <th style="width:120px;">Tahun</th>
                            <th>Pekerjaan</th>
                            <th>Deskripsi</th>
                            <th style="width:170px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr><td colspan="5" class="text-center">Belum ada data riwayat.</td></tr>
                        <?php else: foreach ($rows as $i => $r): ?>
                            <tr>
                                <td><?php echo $i+1; ?></td>
                                <td><?php echo htmlspecialchars($r['tahun']); ?></td>
                                <td><?php echo htmlspecialchars($r['pekerjaan']); ?></td>
                                <td><?php echo htmlspecialchars(substr($r['deskripsi'],0,120)); ?><?php echo (strlen($r['deskripsi'])>120)?'...':''; ?></td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?php echo $r['id']; ?>" class="btn btn-warning btn-sm text-white me-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <a href="hapus.php?id=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>