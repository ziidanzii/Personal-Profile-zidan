<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = $base ?? '/pkl/pp/pp_backend';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Admin Panel</title>

<link rel="icon" type="image/png" href="/pkl/pp/public/img/icon/logo.png">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons for layanan icon preview/display -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="<?= $base ?>/css/styles.css" rel="stylesheet">
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
</head>

<body class="sb-nav-fixed">

<!-- Query untuk kontak baru SEBELUM navbar -->
<?php
// Include koneksi database
require_once __DIR__ . '/koneksi.php'; // Sesuaikan jika koneksi.php ada di luar folder partials

// Inisialisasi variabel default
$kontak_baru = 0;
$kontak_terbaru = [];

if (isset($mysqli) && !$mysqli->connect_error) {
    // 1. Hitung kontak yang BELUM DIBACA (is_read = 0)
    // Perbaikan: Definisikan $res_count di sini
    $res_count = $mysqli->query("SELECT COUNT(*) as jumlah FROM kontak WHERE is_read = 0 AND is_deleted = 0");
    
    if ($res_count) {
        $row = $res_count->fetch_assoc();
        $kontak_baru = $row['jumlah'];
    }
    
    // 2. Ambil 5 kontak terbaru untuk dropdown
    $res_latest = $mysqli->query("SELECT id, nama, judul, created_at FROM kontak WHERE is_deleted = 0 ORDER BY created_at DESC LIMIT 5");
    if ($res_latest) {
        while ($r = $res_latest->fetch_assoc()) {
            $kontak_terbaru[] = $r;
        }
    }
}
?>

<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <button class="btn btn-link btn-sm me-4" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    <a class="navbar-brand ps-3 d-flex align-items-center" href="<?= $base ?>/pages/admin/index.php">
        <img src="/pkl/pp/public/img/icon/zidan1.png" alt="Admin Panel" style="height: 40px; width: auto;">
    </a>
    
    <!-- Navbar Items -->
    <div class="navbar-nav ms-auto me-3">
        <!-- Notifikasi Kontak -->
        <div class="nav-item dropdown">
            <a class="nav-link position-relative" href="#" id="kontakDropdown" role="button" 
               data-bs-toggle="dropdown" aria-expanded="false" title="Kontak Masuk">
                <i class="fas fa-envelope fa-lg" id="kontak-notif-bell"></i>
                <?php if ($kontak_baru > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                      id="kontak-notif-count" style="font-size: 0.6em; display: inline;">
                    <?= $kontak_baru > 9 ? '9+' : $kontak_baru ?>
                </span>
                <?php else: ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                      id="kontak-notif-count" style="font-size: 0.6em; display: none;">0</span>
                <?php endif; ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="kontakDropdown" style="min-width: 300px;">
                <li>
                    <h6 class="dropdown-header bg-light">
                        <i class="fas fa-address-book me-2"></i>Kontak Terbaru
                    </h6>
                </li>
                <?php if (empty($kontak_terbaru)): ?>
                <li><a class="dropdown-item text-center py-3 text-muted" href="#">
                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                    Belum ada kontak
                </a></li>
                <?php else: foreach ($kontak_terbaru as $k): ?>
                <li>
                    <a class="dropdown-item" href="<?= $base ?>/pages/kontak/index.php#detailKontak-<?= $k['id'] ?>">
                        <div class="d-flex w-100 justify-content-between">
                            <strong class="mb-1"><?= htmlspecialchars($k['nama']) ?></strong>
                            <small class="text-muted"><?= date('H:i', strtotime($k['created_at'])) ?></small>
                        </div>
                        <p class="mb-0 text-truncate" style="max-width: 250px;">
                            <?= htmlspecialchars($k['judul']) ?>
                        </p>
                    </a>
                </li>
                <?php endforeach; endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-center text-primary" href="<?= $base ?>/pages/kontak/index.php">
                        <i class="fas fa-eye me-1"></i>Lihat Semua Kontak
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
// Untuk auto-refresh notifikasi setiap 30 detik
let lastCount = <?= $kontak_baru ?>;

function checkNewContacts() {
    fetch('<?= $base ?>/pages/kontak/get_new_count.php')
        .then(response => response.json())
        .then(data => {
            const bellIcon = document.getElementById('kontak-notif-bell');
            const countBadge = document.getElementById('kontak-notif-count');
            const sidebarBadge = document.getElementById('kontak-notif-badge-sidebar');
            
            if (data.count > 0) {
                // Update header badge
                countBadge.innerText = data.count > 9 ? '9+' : data.count;
                countBadge.style.display = 'inline';
                bellIcon.classList.add('text-warning');
                
                // Update sidebar badge
                if (sidebarBadge) {
                    sidebarBadge.innerText = data.count > 9 ? '9+' : data.count;
                    sidebarBadge.style.display = 'inline';
                }
                
                // Animasi jika ada kontak baru
                if (data.count > lastCount) {
                    bellIcon.classList.add('bell-ringing');
                    setTimeout(() => {
                        bellIcon.classList.remove('bell-ringing');
                    }, 1000);
                    
                    // Notifikasi browser (jika diizinkan)
                    if (Notification.permission === "granted" && data.count > lastCount) {
                        new Notification("Kontak Baru!", {
                            body: `Ada ${data.count - lastCount} kontak baru masuk`,
                            icon: "/pkl/pp/public/img/icon/logo.png"
                        });
                    }
                }
            } else {
                countBadge.style.display = 'none';
                bellIcon.classList.remove('text-warning');
                
                if (sidebarBadge) {
                    sidebarBadge.style.display = 'none';
                }
            }
            
            lastCount = data.count;
        });
}

// Cek kontak baru setiap 30 detik
setInterval(checkNewContacts, 30000);

// Minta izin notifikasi browser saat pertama kali
document.addEventListener('DOMContentLoaded', function() {
    if (Notification.permission === "default") {
        Notification.requestPermission();
    }
    
    // Panggil sekali saat load
    checkNewContacts();
});
</script>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php 
        include __DIR__ . '/sidebar.php'; 
        ?>
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">