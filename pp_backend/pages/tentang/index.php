<?php 
// Pastikan session dimulai (jika belum ada di auth.php)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../../partials/auth.php'; 
require_login(); 
include __DIR__ . '/../../partials/header.php'; 
include __DIR__ . '/../../partials/koneksi.php'; 

// --- 1. LOGIKA PENGAMBILAN DATA ---
$about = null;

if (isset($db_available) && $db_available) {
    // Ambil semua kolom termasuk link_cv
    $sql = "SELECT id, nama, pekerjaan, tanggal_lahir, instagram, telepon, kota, email, perkenalan, gambar, link_cv 
            FROM about WHERE id = 1 LIMIT 1";
    
    $stmt = $mysqli->prepare($sql);
    
    if ($stmt) {
        $stmt->execute();
        $stmt->bind_result($id, $nama, $pekerjaan, $tanggal_lahir, $instagram, $telepon, $kota, $email, $perkenalan, $gambar, $link_cv);
        
        if ($stmt->fetch()) {
            $about = [
                'id'            => $id,
                'nama'          => $nama,
                'pekerjaan'     => $pekerjaan,
                'tanggal_lahir' => $tanggal_lahir,
                'instagram'     => $instagram,
                'telepon'       => $telepon,
                'kota'          => $kota,
                'email'         => $email,
                'perkenalan'    => $perkenalan,
                'gambar'        => $gambar,
                'link_cv'       => $link_cv
            ];
        }
        $stmt->close();
    }
} 

// Fallback jika data kosong (Baru pertama kali install)
if (!$about) {
    $about = [
        'id'            => 1,
        'nama'          => 'Belum Ada Nama',
        'pekerjaan'     => '-',
        'tanggal_lahir' => '-',
        'email'         => '-',
        'telepon'       => '-',
        'instagram'     => '-',
        'kota'          => '-',
        'perkenalan'    => '-',
        'gambar'        => '',
        'link_cv'       => ''
    ];
}

// --- 2. LOGIKA GAMBAR ---
$path_fisik_gambar = __DIR__ . '/../../../public/img/tentang/' . ($about['gambar'] ?? '');
$url_gambar = '';

// Cek apakah file fisik ada
if (!empty($about['gambar']) && file_exists($path_fisik_gambar)) {
    $url_gambar = '/pkl/pp/public/img/tentang/' . $about['gambar'];
} else {
    // Gambar placeholder jika kosong/tidak ketemu
    $url_gambar = "https://via.placeholder.com/150?text=No+Image";
}

// --- 3. LOGIKA FLASH MESSAGE (Sinkron dengan Edit.php) ---
$flash_message = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']); // Hapus pesan setelah diambil
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Manajemen Profil</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Tentang Saya</li>
    </ol>

    <?php if ($flash_message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> <?= htmlspecialchars($flash_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
            <div class="fw-bold">
                <i class="fas fa-user-edit me-1"></i> Data Profil
            </div>
            <div>
                <a href="export.php" class="btn btn-outline-dark btn-sm me-2">
                    <i class="fas fa-print me-1"></i> ekspor
                </a>
                <a href="edit.php" class="btn btn-primary btn-sm">
                    <i class="fas fa-pen me-1"></i> Edit Profile
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="100">Foto</th>
                            <th>Info Dasar</th>
                            <th>Kontak & CV</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">
                                <img src="<?= $url_gambar; ?>" 
                                     alt="Profile" 
                                     class="rounded shadow-sm border" 
                                     style="width: 80px; height: 80px; object-fit: cover;" />
                            </td>

                            <td>
                                <h5 class="mb-1 text-primary"><?= htmlspecialchars($about['nama']); ?></h5>
                                <span class="badge bg-secondary mb-1"><?= htmlspecialchars($about['pekerjaan']); ?></span>
                                <div class="small text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($about['kota']); ?>
                                </div>
                            </td>

                            <td>
                                <div class="small"><i class="fas fa-envelope me-2 text-secondary"></i> <?= htmlspecialchars($about['email']); ?></div>
                                <div class="small"><i class="fab fa-instagram me-2 text-secondary"></i> <?= htmlspecialchars($about['instagram']); ?></div>
                                
                                <div class="mt-1">
                                    <?php if(!empty($about['link_cv'])): ?>
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>CV Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">No CV</span>
                                    <?php endif; ?>
                                </div>
                            </td>

                            <td class="text-center">
                                <button type="button" class="btn btn-info btn-sm text-white me-1" data-bs-toggle="modal" data-bs-target="#aboutDetailModal" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="edit.php" class="btn btn-warning btn-sm text-white" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="aboutDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title"><i class="fas fa-id-card me-2"></i>Detail Profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row g-4">
          <div class="col-md-5 text-center">
            <img src="<?= $url_gambar; ?>" class="img-fluid rounded shadow border" style="max-height: 300px;" alt="Foto Profil" />
          </div>
          
          <div class="col-md-7">
            <h3 class="mb-3 fw-bold"><?= htmlspecialchars($about['nama']); ?></h3>
            <table class="table table-sm table-borderless">
              <tr><td width="30%" class="fw-bold text-secondary">Pekerjaan</td><td>: <?= htmlspecialchars($about['pekerjaan']); ?></td></tr>
              <tr><td class="fw-bold text-secondary">Tgl Lahir</td><td>: <?= htmlspecialchars($about['tanggal_lahir']); ?></td></tr>
              <tr><td class="fw-bold text-secondary">Alamat</td><td>: <?= htmlspecialchars($about['kota']); ?></td></tr>
              <tr><td class="fw-bold text-secondary">Email</td><td>: <?= htmlspecialchars($about['email']); ?></td></tr>
              <tr><td class="fw-bold text-secondary">Telepon</td><td>: <?= htmlspecialchars($about['telepon']); ?></td></tr>
              <tr><td class="fw-bold text-secondary">Instagram</td><td>: <?= htmlspecialchars($about['instagram']); ?></td></tr>
              
              <tr>
                  <td class="fw-bold text-secondary">CV / Resume</td>
                  <td>: 
                    <?php if (!empty($about['link_cv'])): ?>
                      <a href="<?= htmlspecialchars($about['link_cv']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                        <i class="fas fa-download me-1"></i> Lihat / Download CV
                      </a>
                    <?php else: ?>
                      <span class="text-muted fst-italic">Belum upload Link CV</span>
                    <?php endif; ?>
                  </td>
              </tr>
            </table>
            
            <hr>
            <h6 class="fw-bold">Perkenalan:</h6>
            <div class="bg-light p-3 rounded border text-muted">
                <?= nl2br(htmlspecialchars($about['perkenalan'])); ?>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <a href="edit.php" class="btn btn-warning text-white"><i class="fas fa-edit me-1"></i> Edit</a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>