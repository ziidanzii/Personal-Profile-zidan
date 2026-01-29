<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';
include __DIR__ . '/../../partials/header.php';

/* =========================
   AMBIL DATA DASHBOARD
   ========================= */

// 1. AMBIL DATA HERO
$hero = null;
$stmt = $mysqli->prepare("SELECT id, greeting, nama, pekerjaan, gambar FROM hero WHERE id = 1 LIMIT 1");
if ($stmt) {
    $stmt->execute();
    $stmt->bind_result($hid, $hgreeting, $hnama, $hpekerjaan, $hgambar);
    if ($stmt->fetch()) {
        $hero = compact('hid','hgreeting','hnama','hpekerjaan','hgambar');
    }
    $stmt->close();
}

// 2. FUNGSI STATISTIK
function countData($mysqli, $table) {
    $result = $mysqli->query("SELECT COUNT(*) FROM $table");
    return ($result) ? $result->fetch_row()[0] : 0;
}

$stats = [
    ['Riwayat',  countData($mysqli, 'riwayat'),  'fa-history',     'bg-primary'],
    ['Blog',     countData($mysqli, 'blog'),     'fa-blog',        'bg-info'],
    ['Proyek',   countData($mysqli, 'proyek'),   'fa-folder-open', 'bg-warning'],
    ['Keahlian', countData($mysqli, 'keahlian'), 'fa-tools',       'bg-danger'],
    ['Sosmed',   countData($mysqli, 'sosmed'),   'fa-share-alt',   'bg-dark'],
];

// 3. PROYEK TERBARU (Update: Ambil Deskripsi & Gambar untuk Modal)
$proyekTerbaru = [];
$resProyek = $mysqli->query("SELECT id, judul, pekerjaan, gambar, deskripsi FROM proyek ORDER BY id DESC LIMIT 3");
if ($resProyek) while ($r = $resProyek->fetch_assoc()) $proyekTerbaru[] = $r;

// 4. KONTAK TERBARU (3 pesan yang belum dibaca)
$kontakTerbaru = [];
$resKontak = $mysqli->query("SELECT id, nama, email, judul, pesan, created_at FROM kontak WHERE is_read = 0 ORDER BY created_at DESC LIMIT 3");
if ($resKontak) while ($r = $resKontak->fetch_assoc()) $kontakTerbaru[] = $r;

$hero_img = (!empty($hero['hgambar'])) ? '/pkl/pp/public/img/hero/' . $hero['hgambar'] : '/pkl/pp/public/img/hero/default-hero.jpg';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Selamat datang kembali, Azzidan!</li>
    </ol>

    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card mb-4 border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom border-warning border-3">
                    <h6 class="m-0 font-weight-bold text-warning">
                        <i class="fas fa-desktop me-2"></i>Live Preview Hero
                    </h6>
                    <a href="../hero/edit.php" class="btn btn-sm btn-warning shadow-sm fw-bold">
                        <i class="fas fa-edit me-1"></i> Edit Hero
                    </a>
                </div>
                <!-- Hero Preview -->
                <div class="card-body p-0">
                    <div style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?= htmlspecialchars($hero_img) ?>'); background-size: cover; background-position: center; height: 300px; display: flex; align-items: center; justify-content: center; text-align: center; color: white;">
                        <div class="px-3">
                            <p class="mb-1 small text-uppercase " style="letter-spacing: 3px; color: #ffffff;"><?= htmlspecialchars($hero['hgreeting'] ?? 'Hallo') ?></p>
                            <h2 class="display-5 fw-bold mb-0"><?= htmlspecialchars($hero['hnama'] ?? 'User') ?></h2>
                            <p class="lead mb-0 text-white-50 small"><?= htmlspecialchars($hero['hpekerjaan'] ?? '-') ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm mb-4 h-100 border-top border-warning border-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-envelope me-2 text-warning"></i>3 Pesan Terbaru</h6>
                    <a href="../kontak/index.php" class="btn btn-sm btn-warning fw-bold">Lihat Semua</a>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    <?php if (!empty($kontakTerbaru)): ?>
                        <?php foreach ($kontakTerbaru as $k): ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <h6 class="mb-1 fw-bold text-dark"><?= htmlspecialchars($k['nama']) ?></h6>
                            <small class="text-muted d-block mb-2"><?= htmlspecialchars($k['email']) ?></small>
                            <small class="text-muted d-block mb-2" style="font-size: 0.75rem;"><?= date('d/m/Y H:i', strtotime($k['created_at'])) ?> WIB</small>
                            <div class="bg-light p-2 rounded small text-secondary" style="border-left: 3px solid var(--bs-warning);">
                                <strong><?= htmlspecialchars($k['judul']) ?></strong><br>
                                "<?= htmlspecialchars(substr($k['pesan'], 0, 80)) ?><?= strlen($k['pesan']) > 80 ? '...' : '' ?>"
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted small">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            Tidak ada pesan baru
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <?php foreach ($stats as $s): ?>
        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card border-0 shadow-sm h-100 border-bottom border-4" style="border-color: var(--bs-<?= str_replace('bg-', '', $s[3]) ?>) !important;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="p-2 rounded <?= $s[3] ?> text-white small"><i class="fas <?= $s[2] ?>"></i></div>
                        <h4 class="mb-0 fw-bold"><?= $s[1] ?></h4>
                    </div>
                    <div class="text-muted small fw-bold text-uppercase mt-2" style="font-size: 0.7rem;"><?= $s[0] ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4 shadow-sm border-0 border-top border-dark border-3">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-folder me-2" style="color: orange;"></i></i>3 Proyek Terbaru</h6>
                    <a href="../proyek/index.php" class="btn btn-sm btn-outline-dark">Kelola Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="80">Gambar</th>
                                    <th>Judul Proyek</th>
                                    <th>Kategori</th>
                                    <th class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($proyekTerbaru): foreach ($proyekTerbaru as $p): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($p['gambar'])): ?>
                                            <img src="/pkl/pp/public/img/proyek/<?= htmlspecialchars($p['gambar']) ?>" class="rounded" style="width:50px; height:50px; object-fit:cover;">
                                        <?php else: ?>
                                            <div class="bg-light text-center rounded pt-2" style="width:50px; height:50px; font-size:10px;">No Img</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?= htmlspecialchars($p['judul']) ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['pekerjaan']) ?></span></td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalDashboardProyek-<?= $p['id'] ?>">
                                            <i class="fas fa-eye"></i> Lihat
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                <tr><td colspan="4" class="text-center py-3">Belum ada proyek.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php foreach ($proyekTerbaru as $p): ?>
<div class="modal fade" id="modalDashboardProyek-<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Detail Proyek</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <?php if (!empty($p['gambar'])): ?>
                            <img src="/pkl/pp/public/img/proyek/<?= htmlspecialchars($p['gambar']) ?>" class="img-fluid rounded shadow-sm">
                        <?php else: ?>
                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:200px;">
                                <span class="text-muted">Tidak ada gambar</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-7">
                        <h4 class="fw-bold mb-1" style="color: orange;"><?= htmlspecialchars($p['judul']) ?></h4>
                        <p class="text-muted mb-3"><i class="fas fa-tag me-1"></i> <?= htmlspecialchars($p['pekerjaan']) ?></p>
                        <hr>
                        <h6>Deskripsi:</h6>
                        <div class="small text-secondary" style="max-height: 200px; overflow-y: auto;">
                            <?= nl2br(htmlspecialchars($p['deskripsi'])) ?>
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

<?php include __DIR__ . '/../../partials/footer.php'; ?>