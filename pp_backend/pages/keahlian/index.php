<?php
session_start();
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

$rows = [];
if (isset($db_available) && $db_available) {
    // Ensure kategori column exists (migration helper)
    try {
        $c = $mysqli->query("SHOW COLUMNS FROM keahlian LIKE 'kategori'");
        if ($c && $c->num_rows == 0) {
            $mysqli->query("ALTER TABLE keahlian ADD COLUMN kategori VARCHAR(20) NOT NULL DEFAULT 'frontend'");
        }
    } catch (Throwable $e) {}

    $res = $mysqli->query("SELECT id, skill, persen, kategori FROM keahlian ORDER BY skill ASC");
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
}

$flash = $_SESSION['flash'] ?? null; 
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Keahlian</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Keahlian</li>
    </ol>

    <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

     <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
                <div><i class="fas fa-tools me-1"></i>Daftar Keahlian</div>
            <div>
                <a href="export.php" class="btn btn-outline-dark btn-sm me-2">
                    <i class="fas fa-print me-1"></i> ekspor
                </a>
                <a href="tambah.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Keahlian
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Nama Keahlian</th>
                            <th width="120" class="text-center">Kategori</th>
                            <th width="120" class="text-center">Level (%)</th>
                            
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    Belum ada data keahlian.
                                </td>
                            </tr>
                        <?php else: foreach ($rows as $i => $r): ?>
                            <tr>
                                <td class="text-center"><?= $i+1 ?></td>
                                <td class="fw-bold text-black"><?= htmlspecialchars($r['skill']) ?></td>
                                <td class="text-center">
                                    <div class="badge <?= ($r['kategori'] ?? 'frontend') === 'backend' ? 'bg-primary text-white' : 'bg-warning text-dark' ?> rounded-pill" 
     style="<?= ($r['kategori'] ?? '') === 'backend' ? 'background-color: #25252a !important;' : '' ?>">
    <?= htmlspecialchars(ucfirst($r['kategori'] ?? 'frontend')) ?>
</div>
                                </td>
                                <td class="text-center">
                                    <div class="badge bg-dark rounded-pill"><?= htmlspecialchars($r['persen']) ?>%</div>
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
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>