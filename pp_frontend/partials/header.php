<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Zidan Personal Profile</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
<link rel="icon" type="image/png" href="/pkl/pp/public/img/icon/logo.png">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="template/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="template/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <!-- Font Awesome for sosmed icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2Pkf6ufV1Z1SgQqsTKnz03WxZmf0RduCMsZ/HXXdK5vC41u5g2+7xO5+AA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="template/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="template/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="template/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <!-- Main CSS File -->
  <link href="template/assets/css/main.css" rel="stylesheet">

  <!-- Custom filters (noise overlay for hero, etc.) -->
  <link href="/pkl/PP/pp_frontend/template/assets/css/filter.css" rel="stylesheet">

  
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

      <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
  <img src="/pkl/pp/public/img/icon/zidan1.png" alt="Zidan" class="rounded" style="height: 40px; width: auto;">
</a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#tentang">tentang</a></li>
          <li><a href="#riwayat">riwayat</a></li>
          <li><a href="#keahlian">keahlian</a></li>
          <li><a href="#layanan">layanan</a></li>
          <li><a href="#blog">blog</a></li>
          <li><a href="#proyek">proyek</a></li>
          <li><a href="#kontak">kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <?php
      // Tampilkan social links dari tabel sosmed jika tersedia
      if (!isset($conn)) {
    include_once __DIR__ . '/../config/koneksi.php';
}

// MENGGUNAKAN PREPARED STATEMENT UNTUK KEAMANAN
$stmt = mysqli_prepare($conn, "SELECT judul, icon, link FROM sosmed ORDER BY id ASC");
mysqli_stmt_execute($stmt);
$query_sosmed = mysqli_stmt_get_result($stmt);
?>

      <div class="header-social-links">
        <?php if ($query_sosmed && mysqli_num_rows($query_sosmed) > 0): ?>
          <?php 
          // Mapping FontAwesome ke Bootstrap Icons
          $fa_to_bi = [
            'fa-youtube' => 'bi-youtube',
            'fa-instagram' => 'bi-instagram',
            'fa-facebook' => 'bi-facebook',
            'fa-whatsapp' => 'bi-whatsapp',
            'fa-twitter' => 'bi-twitter-x',
            'fa-linkedin' => 'bi-linkedin',
            'fa-github' => 'bi-github',
            'fa-tiktok' => 'bi-tiktok'
          ];
          
          while ($s = mysqli_fetch_assoc($query_sosmed)):
            $icon = trim($s['icon'] ?? '');
            $link = $s['link'] ?? '#';
            $title = $s['judul'] ?? '';
            $icon_name = basename($icon);
            $img_path = $_SERVER['DOCUMENT_ROOT'] . '/pkl/PP/public/img/sosmed/' . $icon_name;
            $is_image = preg_match('/\.(jpg|jpeg|png|gif|webp|svg)$/i', $icon);
            $is_fa = preg_match('/fa-/', $icon);
            
            // Convert FA to BI
            $bi_class = 'bi-link-45deg'; // default
            if ($is_fa) {
              foreach ($fa_to_bi as $fa => $bi) {
                if (strpos($icon, $fa) !== false) {
                  $bi_class = $bi;
                  break;
                }
              }
            }
          ?>
            <a href="<?= htmlspecialchars($link) ?>" target="_blank" rel="noopener noreferrer" title="<?= htmlspecialchars($title) ?>">
              <?php if ($is_fa): ?>
                <i class="bi <?= $bi_class ?>" style="color:#000!important;"></i>
              <?php elseif ($is_image && file_exists($img_path)): ?>
                <img src="/pkl/PP/public/img/sosmed/<?= htmlspecialchars($icon_name) ?>" alt="<?= htmlspecialchars($title) ?>" style="width:20px;height:20px;object-fit:contain;filter: grayscale(1) brightness(0);">
              <?php else: ?>
                <i class="bi bi-link-45deg"></i>
              <?php endif; ?>
            </a>
          <?php endwhile; ?>
        <?php else: ?>
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        <?php endif; ?>
      </div>

    </div>
  </header>