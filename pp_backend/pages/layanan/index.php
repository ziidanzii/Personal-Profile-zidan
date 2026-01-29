<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

$rows = [];
if (isset($db_available) && $db_available) {
    $res = $mysqli->query("SELECT id, judul, icon, deskripsi, created_at, updated_at FROM layanan ORDER BY created_at DESC");
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
}

$flash = $_SESSION['flash'] ?? null; 
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Layanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Layanan</li>
    </ol>

    <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div><i class="fas fa-cogs me-1"></i> Daftar Layanan</div>
            <a href="tambah.php" class="btn btn-primary btn-sm ">
                <i class="fas fa-plus-circle me-1"></i> Tambah Layanan
            </a>
        </div>
        <div class="card-body">
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable" id="layananTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th width="100">Icon</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    Belum ada data layanan.
                                </td>
                            </tr>
                        <?php else: 
                            foreach ($rows as $i => $r): 
                                $is_bi_icon = !empty($r['icon']) && preg_match('/\\bbi\\b|\\bbi\-/i', $r['icon']);
                        ?>
                            <tr>
                                <td class="text-center"><?php echo $i + 1; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($r['judul']); ?></strong>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 300px;">
                                        <?php echo htmlspecialchars($r['deskripsi'] ?? '-'); ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php if ($is_bi_icon): ?>
                                        <div class="bi-icon-preview">
                                            <i class="<?php echo htmlspecialchars($r['icon']); ?>"></i>
                                        </div>
                                        <small class="text-muted d-block">Bootstrap Icon</small>
                                    <?php elseif (!empty($r['icon'])): ?>
                                        <img src="/pkl/pp/public/img/layanan/<?php echo htmlspecialchars($r['icon']); ?>" 
                                             alt="Icon" 
                                             class="icon-preview rounded"
                                             style="max-width: 50px; max-height: 50px; object-fit: contain;"
                                             onerror="this.src='https://via.placeholder.com/48?text=No+Image'">
                                        <small class="text-muted d-block">Gambar</small>
                                    <?php else: ?>
                                        <div class="text-muted">
                                            <i class="fas fa-ban fa-lg"></i><br>
                                            <small>Tidak ada</small>
                                        </div>
                                    <?php endif; ?>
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

<!-- Tambahkan script untuk DataTables jika diperlukan -->
<script>
    $(document).ready(function() {
        $('#layananTable').DataTable({
            "pageLength": 10,
            "language": {
                "search": "Cari:",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>

<?php include __DIR__ . '/../../partials/footer.php'; ?>