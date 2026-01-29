<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

if (isset($db_available) && $db_available) {
    $mysqli->query("UPDATE kontak SET is_read = 1 WHERE is_read = 0 AND is_deleted = 0");
}

$rows = [];
if (isset($db_available) && $db_available) {
    $res = $mysqli->query("SELECT id, nama, email, telepon, judul, pesan, created_at FROM kontak WHERE is_deleted = 0 ORDER BY created_at DESC");
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
}

$flash = $_SESSION['flash'] ?? null; 
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Kontak</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Kontak</li>
    </ol>

    <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div><i class="fas fa-address-book me-1"></i> Daftar Kontak</div>
            <div>
                <a href="export.php" class="btn btn-outline-dark btn-sm me-2">
                    <i class="fas fa-print me-1"></i> ekspor
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th>Pengirim</th>
                            <th>Subjek & Pesan</th>
                            <th width="150" class="text-center">Tanggal</th>
                            <th width="150" class="text-center">Telepon</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    Belum ada data kontak.
                                </td>
                            </tr>
                        <?php else: foreach ($rows as $i => $r): ?>
                            <tr>
                                <td class="text-center"><?= $i+1 ?></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($r['nama']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($r['email']) ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($r['judul']) ?></div>
                                    <div class="text-truncate text-muted" style="max-width: 300px;">
                                        <?= htmlspecialchars($r['pesan']) ?>
                                    </div>
                                </td>
                                <td class="text-center small">
                                    <div class="fw-bold text-dark"><?= date('d/m/Y', strtotime($r['created_at'])) ?><br></div>
                                    <span class="text-muted"><?= date('H:i', strtotime($r['created_at'])) ?> WIB</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?= htmlspecialchars($r['telepon'] ?? '') ?></div>
                                     <div class="text-truncate text-muted" style="max-width: 300px;"></div>
                                    </div>
                                </td>
                                
                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-sm text-white me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detailKontak-<?= $r['id'] ?>" 
                                            title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <a href="hapus.php?id=<?= $r['id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus pesan dari <?= $r['nama'] ?>?')" 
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
            <?php
                $mailtoSubject = rawurlencode('Re: ' . ($r['judul'] ?? ''));
                $mailtoBody = rawurlencode(
                    "Halo " . ($r['nama'] ?? '') . ",\n\n" .
                    "Terkait pesan Anda:\n" . ($r['pesan'] ?? '') . "\n\n" .
                    "Balasan:\n"
                );
            ?>
            <div class="modal fade" id="detailKontak-<?= $r['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content text-start">
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fas fa-envelope me-2"></i>Detail Pesan Kontak</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="bg-light p-3 rounded h-100">
                                        <h6 class="fw-bold text-uppercase small text-muted mb-3 border-bottom pb-2">Informasi Pengirim</h6>
                                        <p class="mb-1 small"><strong>Nama:</strong></p>
                                        <p class="mb-3 text-dark"><?= htmlspecialchars($r['nama']) ?></p>
                                        
                                        <p class="mb-1 small"><strong>Email:</strong></p>
                                        <p class="mb-3"><a href="mailto:<?= $r['email'] ?>" class="text-decoration-none"><?= htmlspecialchars($r['email']) ?></a></p>
                                        
                                        <p class="mb-1 small"><strong>Telepon:</strong></p>
                                        <p class="mb-3 text-dark"><?= htmlspecialchars($r['telepon'] ?? '') ?></p>                                       
                                        
                                        <p class="mb-1 small"><strong>Waktu Kirim:</strong></p>
                                        <p class="mb-0 text-dark"><?= date('d F Y', strtotime($r['created_at'])) ?><br><?= date('H:i', strtotime($r['created_at'])) ?> WIB</p>
                                    </div>
                                </div>
                                <div class="col-md-7 mt-3 mt-md-0">
                                    <h6 class="fw-bold text-uppercase small text-muted mb-2 border-bottom pb-2">Isi Pesan</h6>
                                    <h5 class="fw-bold mb-3"><?= htmlspecialchars($r['judul']) ?></h5>
                                    <div class="p-3 border rounded bg-white" style="min-height: 150px; white-space: pre-wrap;"><?= nl2br(htmlspecialchars($r['pesan'])) ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer d-flex flex-wrap gap-2">
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-reply me-1"></i> Balas via…
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="mailto:<?= htmlspecialchars($r['email']) ?>?subject=<?= $mailtoSubject ?>&body=<?= $mailtoBody ?>" title="Buka mail client default">
                                            <i class="fas fa-envelope-open-text me-2 text-primary"></i> Email Default
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="https://mail.google.com/mail/?view=cm&to=<?= rawurlencode($r['email']) ?>&su=<?= $mailtoSubject ?>&body=<?= $mailtoBody ?>&tf=1" target="_blank" rel="noopener" title="Buka composer Gmail di browser">
                                            <i class="fab fa-google me-2 text-danger"></i> Gmail (Browser)
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('<?= $base ?>/pages/kontak/mark_as_read.php');
    
    // Sembunyikan badge notifikasi di header dan sidebar
    const kontakNotifCount = document.getElementById('kontak-notif-count');
    const kontakNotifBadgeSidebar = document.getElementById('kontak-notif-badge-sidebar');
    const kontakNotifBell = document.getElementById('kontak-notif-bell');
    
    if (kontakNotifCount) {
        kontakNotifCount.style.display = 'none';
    }
    if (kontakNotifBadgeSidebar) {
        kontakNotifBadgeSidebar.style.display = 'none';
    }
    if (kontakNotifBell) {
        kontakNotifBell.classList.remove('text-warning');
    }
});
</script>

<?php include __DIR__ . '/../../partials/footer.php'; ?>