<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

$rows = [];
if (isset($db_available) && $db_available) {
    $res = $mysqli->query("SELECT id, judul, pekerjaan, deskripsi, gambar FROM proyek ORDER BY id DESC");
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
}

$flash = $_SESSION['flash'] ?? null; 
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Proyek</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Proyek</li>
    </ol>

    <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div><i class="fas fa-folder-open me-1"></i> Daftar Proyek</div>
            <div>
                <a href="export.php" class="btn btn-outline-dark btn-sm me-2">
                    <i class="fas fa-print me-1"></i> ekspor
                </a>
                <a href="tambah.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Proyek
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th width="100" class="text-center">Gambar</th>
                            <th>Judul</th>
                            <th>Pekerjaan</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    Belum ada data proyek.
                                </td>
                            </tr>
                        <?php else: foreach ($rows as $i => $r): ?>
                            <tr>
                                <td class="text-center"><?= $i+1 ?></td>
                                <td class="text-center">
                                    <?php if (!empty($r['gambar'])): ?>
                                        <img src="/pkl/pp/public/img/proyek/<?= htmlspecialchars($r['gambar']) ?>" 
                                             alt="gambar" 
                                             style="width:60px;height:60px;object-fit:cover;border-radius:6px;" />
                                    <?php else: ?>
                                        <div class="text-muted small">No image</div>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($r['judul']) ?></td>
                                <td><?= htmlspecialchars($r['pekerjaan']) ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-sm text-white me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detailProyek-<?= $r['id'] ?>" 
                                            title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <a href="edit.php?id=<?= $r['id'] ?>" 
                                       class="btn btn-warning btn-sm text-white me-1" 
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <a href="hapus.php?id=<?= $r['id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus proyek ini?')" 
                                       title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <?php foreach ($rows as $r): ?>
            <div class="modal fade" id="detailProyek-<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Detail Proyek</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <div class="row">
                      <div class="col-md-5 text-center mb-3 mb-md-0">
                        <?php if (!empty($r['gambar'])): ?>
                            <img src="/pkl/pp/public/img/proyek/<?= htmlspecialchars($r['gambar']) ?>" 
                                 alt="gambar" 
                                 class="img-fluid rounded mb-3" 
                                 style="max-height:300px;object-fit:cover;" />
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:200px;">
                                <span class="text-muted">Tidak ada gambar</span>
                            </div>
                        <?php endif; ?>
                      </div>
                      
                      <div class="col-md-7">
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($r['judul']) ?></h4>
                        <p class="text-muted mb-2">
                            <i class="fas fa-briefcase me-1"></i> <?= htmlspecialchars($r['pekerjaan']) ?>
                        </p>
                        <hr />
                        <div class="proyek-deskripsi" style="max-height: 250px; overflow-y: auto;">
                            <?= nl2br(htmlspecialchars($r['deskripsi'])) ?>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>