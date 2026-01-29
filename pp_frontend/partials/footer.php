<?php
// Ambil data sosmed dari database
// Gunakan koneksi yang sudah ada ($conn) jika tersedia, kalau tidak include koneksi
if (!isset($conn)) {
    include_once __DIR__ . '/../config/koneksi.php';
}

// KEAMANAN: Menggunakan Prepared Statement untuk Sosmed
$stmt_sosmed = $conn->prepare("SELECT judul, icon, link FROM sosmed ORDER BY id ASC");
$stmt_sosmed->execute();
$query_sosmed = $stmt_sosmed->get_result();

// KEAMANAN: Menggunakan Prepared Statement untuk Layanan Footer
$query_layanan_footer = false;
if (isset($conn)) {
    $stmt_layanan = $conn->prepare("SELECT id, judul FROM layanan ORDER BY id ASC LIMIT 6");
    $stmt_layanan->execute();
    $query_layanan_footer = $stmt_layanan->get_result();
}
?>

<footer id="footer" class="footer position-relative dark-background">
  <div class="container text-center">

    <div class="social-links d-flex justify-content-center mb-4">
      <?php if ($query_sosmed && $query_sosmed->num_rows > 0): ?>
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
        
        while($row_sosmed = $query_sosmed->fetch_assoc()): 
          $icon = trim($row_sosmed['icon'] ?? '');
          $link = $row_sosmed['link'] ?? '#';
          $title = $row_sosmed['judul'] ?? '';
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
              <img src="/pkl/PP/public/img/sosmed/<?= htmlspecialchars($icon_name) ?>" alt="<?= htmlspecialchars($title) ?>" style="width: 24px; height: 24px; object-fit: contain; filter: grayscale(1) brightness(0);">
            <?php else: ?>
              <i class="bi bi-link-45deg"></i>
            <?php endif; ?>
          </a>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>

    <div class="copyright-wrapper d-flex justify-content-center align-items-center gap-2">
      <span>© <?= date('Y') ?> <strong>Zidan</strong>. All Rights Reserved</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('sent') === '1') {
        Swal.fire({
          title: 'Berhasil!',
          text: 'Pesan Anda telah terkirim.',
          icon: 'success',
          confirmButtonColor: 'orange'
        }).then(() => {
            window.history.replaceState({}, document.title, window.location.pathname + "#kontak");
        });
      }
    </script>
  </div>
</footer>