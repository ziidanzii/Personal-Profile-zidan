<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base = $base ?? '/pkl/pp/pp_backend';
$currentUri = $_SERVER['REQUEST_URI'] ?? '';
$isKontak = (strpos($currentUri, '/pages/kontak/') !== false) && (strpos($currentUri, '/pages/kontak/sampah.php') === false);
$isSampahKontak = strpos($currentUri, '/pages/kontak/sampah.php') !== false;
$kontak_baru = $kontak_baru ?? 0; // dari header
?>

<nav class="sb-sidenav accordion"
     id="sidenavAccordion"
     style="background-color:#454545; border-right:4px solid orange;">

    <div class="sb-sidenav-menu">
        <div class="nav">

            <!-- CORE -->
            <div class="sb-sidenav-menu-heading text-warning fw-bold">
                Core
            </div>

            <!-- Dashboard -->
            <a class="nav-link text-white <?= strpos($currentUri, '/pages/admin/') !== false ? 'active' : '' ?>"
               href="<?= $base ?>/pages/admin/index.php">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-tachometer-alt"></i>
                </div>
                Dashboard
            </a>

            <!-- Kontak (PINDAH KE CORE + NOTIFIKASI) -->
                <a class="nav-link text-white <?= $isKontak ? 'active' : '' ?>"
               href="<?= $base ?>/pages/kontak/index.php">
                <div class="sb-nav-link-icon position-relative">
                    <i class="fas fa-address-book"></i>

                    <?php if ($kontak_baru > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                              id="kontak-notif-badge-sidebar"
                              style="font-size:0.6em;">
                            <?= $kontak_baru > 9 ? '9+' : $kontak_baru ?>
                        </span>
                    <?php else: ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                              id="kontak-notif-badge-sidebar"
                              style="font-size:0.6em; display: none;">0</span>
                    <?php endif; ?>
                </div>
                Kontak
            </a>

            <!-- Sampah Kontak -->
                <a class="nav-link text-white <?= $isSampahKontak ? 'active' : '' ?>"
               href="<?= $base ?>/pages/kontak/sampah.php">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-trash"></i>
                </div>
                Sampah Kontak
            </a>

            <!-- MANAJEMEN -->
            <div class="sb-sidenav-menu-heading text-warning fw-bold mt-3">
                Manajemen
            </div>

            <?php
            $menus = [
                ['Tentang',  'fa-user',          'tentang'],
                ['Riwayat',  'fa-history',       'riwayat'],
                ['Keahlian', 'fa-tools',         'keahlian'],
                ['Layanan',  'fa-concierge-bell','layanan'],
                ['Blog',     'fa-blog',          'blog'],
                ['Proyek',   'fa-folder-open',   'proyek'],
                ['Sosmed',   'fa-share-alt',     'sosmed'],
            ];

            foreach ($menus as $m):
                $isActive = strpos($currentUri, '/pages/' . $m[2] . '/') !== false;
            ?>
                <a class="nav-link text-white <?= $isActive ? 'active' : '' ?>"
                   href="<?= $base ?>/pages/<?= $m[2] ?>/index.php">
                    <div class="sb-nav-link-icon">
                        <i class="fas <?= $m[1] ?>"></i>
                    </div>
                    <?= $m[0] ?>
                </a>
            <?php endforeach; ?>

            <hr class="bg-secondary">

            <!-- LOGOUT -->
            <a class="nav-link text-danger fw-bold"
               href="<?= $base ?>/pages/logout.php"
               onclick="return confirm('Yakin ingin keluar?')">
                <div class="sb-nav-link-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                Keluar
            </a>

        </div>
    </div>

    <!-- FOOTER -->
    <div class="sb-sidenav-footer text-white"
         style="background-color:rgba(0,0,0,.2)">
        <div class="small text-warning">Login sebagai:</div>
        <strong><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></strong>
    </div>

</nav>