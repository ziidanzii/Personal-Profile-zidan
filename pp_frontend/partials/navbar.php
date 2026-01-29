<main class="main">

    <!-- Hero Section -->
    <?php
$hero_dir = $_SERVER['DOCUMENT_ROOT'] . '/pkl/PP/public/img/hero/';
$hero_url = '/pkl/PP/public/img/hero/';

$hero_img = !empty($hero['gambar']) ? basename($hero['gambar']) : '';
$hero_path = $hero_dir . $hero_img;

if (file_exists($hero_path) && !empty($hero_img)) {
  $hero_style = 'style="position: relative; overflow: hidden; background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url(' . $hero_url . $hero_img . ') center/cover no-repeat;"';
} else {
  $hero_style = 'style="position: relative; overflow: hidden;"';
}
?>

<section id="hero" class="hero section dark-background noise" <?= $hero_style ?>>

  <div class="container text-center" data-aos="fade-up" style="position:relative;z-index:2;">
    <p class="text-light opacity-100">
      <?= htmlspecialchars($hero['greeting'] ?? 'Halo, Saya'); ?>
</p>

    <h1 class="mt-3">
      <?= htmlspecialchars($hero['nama'] ?? ''); ?>
    </h1>

    <p class="lead">
      <?= htmlspecialchars($hero['pekerjaan'] ?? ''); ?>
    </p>

    <a href="#tentang" class="btn-scroll" title="Scroll Down">
      <i class="bi bi-chevron-down"></i>
    </a>
  </div>

</section>
<!-- /Hero Section -->

    <!-- tentang Section -->
    <section id="tentang" class="tentang section">

  <div class="container section-title" data-aos="fade-up">
    <h2>tentang saya</h2>
    <p><?= htmlspecialchars($about['nama'] . ' - ' . $about['pekerjaan']); ?></p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 justify-content-center">

      <div class="col-lg-4">
        <img src="/pkl/PP/public/img/tentang/<?= htmlspecialchars($about['gambar']); ?>"
             class="img-fluid"
             alt="<?= htmlspecialchars($about['nama']); ?>">
      </div>

      <div class="col-lg-8 content">
        <h2><?= htmlspecialchars($about['pekerjaan']); ?></h2>

        <div class="row">
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i>
                <strong>Lahir:</strong>
                <span><?= date('d F Y', strtotime($about['tanggal_lahir'])); ?></span>
              </li>
              <li><i class="bi bi-chevron-right"></i>
                <strong>Instagram:</strong>
                <span><?= htmlspecialchars($about['instagram']); ?></span>
              </li>
              <li><i class="bi bi-chevron-right"></i>
                <strong>Telepon:</strong>
                <span><?= htmlspecialchars($about['telepon']); ?></span>
              </li>
            </ul>
          </div>

          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i>
                <strong>Umur:</strong>
                <span><?= $umur; ?> Tahun</span>
              </li>
              <li><i class="bi bi-chevron-right"></i>
                <strong>Alamat:</strong>
                <span><?= htmlspecialchars($about['kota']); ?></span>
              </li>
              <li><i class="bi bi-chevron-right"></i>
                <strong>Email:</strong>
                <span><?= htmlspecialchars($about['email']); ?></span>
              </li>
            </ul>
          </div>
        </div>

        <p class="py-3">
          <?= nl2br(htmlspecialchars($about['perkenalan'])); ?>
        </p>

        <?php
          $cv_link = trim($about['link_cv'] ?? '');
          if (!empty($cv_link)) {
              // ensure protocol to avoid broken links
              if (!preg_match('#^https?://#i', $cv_link)) {
                  $cv_link = 'https://' . $cv_link;
              }
              // simple sanitization
              $cv_link_safe = htmlspecialchars($cv_link);
          }
        ?>

        <?php if (!empty($cv_link)) : ?>
          <div class="mt-3">
            <a href="<?= $cv_link_safe ?>" target="_blank" rel="noopener" class="btn btn-outline-primary">Download CV</a>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

</section>
  <!-- /tentang Section -->

    <!-- riwayat Section -->
    <section id="riwayat" class="riwayat section">

    <div class="container section-title" data-aos="fade-up">
        <h2>riwayat</h2>
        <p>Saya adalah siswa SMKN 1 Bantul jurusan Rekayasa Perangkat Lunak yang memiliki minat besar dalam pengembangan aplikasi web.</p>
    </div>

    <div class="container">
        <div class="row">

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <h3 class="riwayat-title">Ringkasan Profil</h3>
                <div class="riwayat-item pb-0">
                    <h4><?= htmlspecialchars($about['nama'] ?? 'Azzidan Irsyad'); ?></h4>
                    <p><em><?= nl2br(htmlspecialchars($about['perkenalan'] ?? '')); ?></em></p>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <h3 class="riwayat-title">Data Riwayat</h3>

                <?php if (mysqli_num_rows($query_riwayat) > 0) : ?>
                    <?php while ($row = mysqli_fetch_assoc($query_riwayat)) : ?>
                        <div class="riwayat-item">
                            <h4><?= htmlspecialchars($row['pekerjaan']); ?></h4>
                            
                            <h5><?= htmlspecialchars($row['tahun']); ?></h5>
                            
                            <p><em><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></em></p>
                        </div>
                    <?php endwhile; ?>
                <?php else : ?>
                    <p class="text-muted">Belum ada data riwayat.</p>
                <?php endif; ?>

            </div>

        </div>
    </div>

</section><!-- /riwayat Section -->

    <!-- Keahlian Section -->
<section id="keahlian" class="keahlian section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Keahlian</h2>
    <p>
      Berikut adalah beberapa penguasaan teknologi dan bahasa pemrograman
      yang saya gunakan dalam pengembangan proyek web dan game sederhana.
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row skills-content">
      <div class="col-lg-12">

        <?php
        $frontend_items = [];
        $backend_items = [];
        if (isset($query_keahlian) && mysqli_num_rows($query_keahlian) > 0) {
            mysqli_data_seek($query_keahlian, 0);
            while ($r = mysqli_fetch_assoc($query_keahlian)) {
                $k = strtolower(trim($r['kategori'] ?? 'frontend'));
                if ($k === 'backend') $backend_items[] = $r; else $frontend_items[] = $r;
            }
        }
        ?>

        <div class="row">
          <div class="col-lg-6">
            <h4 class="mb-3">Backend</h4>
            <?php if (!empty($backend_items)): ?>
              <?php foreach ($backend_items as $row): ?>
                <div class="skill-item mb-4">
                  <span class="skill d-flex justify-content-between align-items-center">
                    <?= htmlspecialchars($row['skill']); ?>
                    <i class="val"><?= (int) $row['persen']; ?>%</i>
                  </span>
                  <div class="progress"><div class="progress-bar" role="progressbar" style="width: <?= (int)$row['persen']; ?>%;" aria-valuenow="<?= (int)$row['persen']; ?>" aria-valuemin="0" aria-valuemax="100"></div></div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="text-muted">Belum ada keahlian backend.</p>
            <?php endif; ?>
          </div>

          <div class="col-lg-6">
            <h4 class="mb-3">Frontend</h4>
            <?php if (!empty($frontend_items)): ?>
              <?php foreach ($frontend_items as $row): ?>
                <div class="skill-item mb-4">
                  <span class="skill d-flex justify-content-between align-items-center">
                    <?= htmlspecialchars($row['skill']); ?>
                    <i class="val"><?= (int) $row['persen']; ?>%</i>
                  </span>
                  <div class="progress"><div class="progress-bar" role="progressbar" style="width: <?= (int)$row['persen']; ?>%;" aria-valuenow="<?= (int)$row['persen']; ?>" aria-valuemin="0" aria-valuemax="100"></div></div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="text-muted">Belum ada keahlian frontend.</p>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>

</section>
<!-- End Keahlian Section -->

<!-- Layanan Section -->
<section id="layanan" class="layanan section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Layanan</h2>
    <p>Beberapa layanan yang saya tawarkan untuk pengembangan web, desain UI/UX, dan solusi digital.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

      <?php
        // Pastikan koneksi database tersedia
        if (!isset($conn)) {
          $koneksi_file = __DIR__ . '/../config/koneksi.php';
          if (file_exists($koneksi_file)) include $koneksi_file;
        }

        $query_layanan = false;
        if (isset($conn)) {
          $query_layanan = @mysqli_query($conn, "SELECT * FROM layanan ORDER BY id ASC");
          if ($query_layanan === false) {
            $layanan_error = mysqli_error($conn);
          }
        } else {
          $layanan_error = 'Koneksi database tidak tersedia.';
        }

        if ($query_layanan && mysqli_num_rows($query_layanan) > 0):
          while ($lay = mysqli_fetch_assoc($query_layanan)):
            $icon = trim($lay['icon'] ?? '');
            
            // Deteksi apakah icon adalah Bootstrap Icon (class) atau gambar
            $is_bi_icon = !empty($icon) && (preg_match('/\\bbi\\b|\\bbi\-/i', $icon) === 1);
            
            // Jika bukan BI icon dan ada file gambar
            if (!$is_bi_icon && !empty($icon)) {
              $icon_path = $_SERVER['DOCUMENT_ROOT'] . '/pkl/pp/public/img/layanan/' . $icon;
              if (file_exists($icon_path)) {
                $icon_src = '/pkl/pp/public/img/layanan/' . $icon;
              } else {
                $icon_src = 'https://source.unsplash.com/200x200/?service';
              }
            }
      ?>

      <div class="col-lg-4 col-md-6">
        <div class="card h-100 text-center shadow-sm border-0 layanan-card" id="layanan-<?= $lay['id'] ?>" 
             style="transition: transform 0.3s ease, box-shadow 0.3s ease; cursor: pointer;">
          <div class="card-body d-flex flex-column align-items-center p-4">
            <?php if ($is_bi_icon): ?>
              <!-- Tampilkan Bootstrap Icon -->
              <div class="service-icon mb-3 d-flex align-items-center justify-content-center layanan-icon-box" 
                   style="width:80px;height:80px;background:#fff;border:2px solid #000;border-radius:12px;font-size:2.5rem;color:#000;transition:all 0.3s ease;">
                <i class="<?= htmlspecialchars($icon) ?>"></i>
              </div>
            <?php else: ?>
              <!-- Tampilkan Gambar -->
              <div class="service-icon mb-3 d-flex align-items-center justify-content-center layanan-icon-box" 
                   style="width:80px;height:80px;background:#fff;border:2px solid #000;border-radius:12px;padding:10px;transition:all 0.3s ease;">
                <?php if (!empty($icon_src)): ?>
                  <img src="<?= $icon_src ?>" 
                       alt="<?= htmlspecialchars($lay['judul']) ?>" 
                       style="max-width:100%;max-height:100%;object-fit:contain;border-radius:8px;">
                <?php else: ?>
                  <i class="bi bi-image" style="font-size: 2.5rem; color: #000;"></i>
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <h5 class="card-title fw-bold mb-2" style="color:#000;"><?= htmlspecialchars($lay['judul']) ?></h5>
            <p class="card-text text-muted small mb-0" style="line-height: 1.6;">
              <?= nl2br(htmlspecialchars(substr($lay['deskripsi'], 0, 120))) ?><?= strlen($lay['deskripsi']) > 120 ? '...' : '' ?>
            </p>
          </div>
        </div>
      </div>

      <?php
          endwhile;
        else:
      ?>
      <div class="col-12 text-center">
        <?php if (isset($layanan_error)): ?>
          <p class="text-danger small">Terjadi kesalahan database: <?= htmlspecialchars($layanan_error) ?></p>
        <?php else: ?>
          <p>Belum ada layanan yang terdaftar.</p>
        <?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

    <!-- Blog Section -->
    <section id="blog" class="blog section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Blog & Tutorial</h2>
    <p>Ringkasan singkat tutorial, review, dan solusi proyek. Klik "Baca" untuk melihat detail.</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

      <?php if (mysqli_num_rows($query_blog) > 0) : ?>
        <?php
          $blog_count = 0;
          while ($row = mysqli_fetch_assoc($query_blog)) :
            if (++$blog_count > 3) break;
        ?>

          <?php
          // ===== PATH GAMBAR BLOG (AMAN & DEPLOY READY) =====
          $img_url = (!empty($row['gambar']) &&
                      file_exists($_SERVER['DOCUMENT_ROOT'] . '/pkl/pp/public/img/blog/' . $row['gambar']))
                      ? '/pkl/pp/public/img/blog/' . $row['gambar']
                      : 'https://source.unsplash.com/1600x900/?web,development,code';
          ?>

          <div class="col-lg-4 col-md-6" data-aos="fade-up">
            <div class="card h-100 d-flex flex-column project-blog-card">
              <div class="ratio ratio-16x9">
                <img src="<?= $img_url ?>"
                     alt="<?= htmlspecialchars($row['judul']) ?>"
                     class="card-img-top w-100 h-100" style="object-fit:cover;">
              </div>

              <div class="meta px-3 pt-2 d-flex justify-content-between align-items-center text-muted small">
                <span><?= date('d M Y', strtotime($row['tanggal'])) ?></span>
                <span>By <?= htmlspecialchars($row['penulis']) ?></span>
              </div>

              <div class="card-body d-flex flex-column">
                <h5 class="card-title mt-1">
                  <?= htmlspecialchars($row['judul']) ?>
                </h5>

                <p class="card-text">
                  <?= substr(htmlspecialchars($row['deskripsi']), 0, 100) ?>...
                </p>

                <div class="mt-auto">
                  <button class="btn btn-primary"
                          data-bs-toggle="modal"
                          data-bs-target="#detailBlog-<?= $row['id'] ?>">
                    Baca
                  </button>
                </div>
              </div>
            </div>
          </div>



        <?php endwhile; ?>
      <?php else : ?>
        <div class="col-12 text-center">
          <p>Belum ada artikel blog yang diterbitkan.</p>
        </div>
      <?php endif; ?>

    </div>

    <div class="text-center mt-4">
      <button class="btn btn-outline-primary"
              data-bs-toggle="modal"
              data-bs-target="#modalListSemuaBlog">
        Daftar Semua Artikel
      </button>
    </div>
  </div>

  <!-- Modal Semua Blog -->
  <div class="modal fade" id="modalListSemuaBlog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Semua Judul Blog</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <ul class="list-group list-group-flush">
            <?php
            mysqli_data_seek($query_blog, 0);
            while ($list = mysqli_fetch_assoc($query_blog)) :
              // Resolve thumbnail safely
              $thumb_file = !empty($list['gambar']) ? $_SERVER['DOCUMENT_ROOT'] . '/pkl/pp/public/img/blog/' . basename($list['gambar']) : null;
              $thumb_url = ($thumb_file && file_exists($thumb_file)) ? '/pkl/pp/public/img/blog/' . htmlspecialchars(basename($list['gambar'])) : 'https://source.unsplash.com/400x300/?blog';
            ?>
              <li class="list-group-item d-flex align-items-center">
                <img src="<?= $thumb_url ?>" alt="thumb" class="rounded me-3" style="width:88px;height:56px;object-fit:cover;" />

                <div class="flex-grow-1">
                  <div class="fw-bold"><?= htmlspecialchars($list['judul']) ?></div>
                  <div class="small text-muted"><?= date('d M Y', strtotime($list['tanggal'] ?? 'now')) ?> &middot; <?= htmlspecialchars($list['penulis'] ?? '') ?></div>
                </div>

                <div class="ms-3">
                  <button class="btn btn-sm btn-outline-primary" 
                          data-bs-toggle="modal" 
                          data-bs-target="#detailBlog-<?= $list['id'] ?>" 
                          data-bs-dismiss="modal">
                    Lihat
                  </button>
                </div>
              </li>
            <?php endwhile; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Render detail modals for ALL blog posts so "Lihat" always opens a modal -->
  <?php
    // Reset pointer and loop through all blog posts to render modals
    if (isset($query_blog)) {
      mysqli_data_seek($query_blog, 0);
      while ($m = mysqli_fetch_assoc($query_blog)) :
        $m_img_file = !empty($m['gambar']) ? $_SERVER['DOCUMENT_ROOT'] . '/pkl/pp/public/img/blog/' . basename($m['gambar']) : null;
  ?>
  <div class="modal fade" id="detailBlog-<?= $m['id'] ?>" tabindex="-1" aria-labelledby="detailBlogLabel-<?= $m['id'] ?>" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailBlogLabel-<?= $m['id'] ?>">Detail Blog</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="row">
            <div class="col-md-5 text-center mb-3 mb-md-0">
              <?php if ($m_img_file && file_exists($m_img_file)): ?>
                <img src="<?= '/pkl/pp/public/img/blog/' . htmlspecialchars(basename($m['gambar'])) ?>" 
                     alt="gambar" 
                     class="img-fluid rounded shadow-sm" 
                     style="max-height:300px; width:100%; object-fit:cover;" />
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:200px;">
                  <span class="text-muted fst-italic">Tidak ada gambar</span>
                </div>
              <?php endif; ?>
            </div>

            <div class="col-md-7">
              <h4 class="fw-bold mb-1"><?= htmlspecialchars($m['judul']) ?></h4>
              <p class="text-muted small mb-2">
                <i class="bi bi-calendar-event me-1"></i> <?= date('d F Y', strtotime($m['tanggal'])) ?> 
                <span class="mx-2">|</span> 
                <i class="bi bi-person me-1"></i> <?= htmlspecialchars($m['penulis']) ?>
              </p>
              <hr />
              <div class="blog-deskripsi" style="max-height: 250px; overflow-y: auto; text-align: justify;">
                <?= nl2br(htmlspecialchars($m['deskripsi'])) ?>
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
  <?php
      endwhile;
    }
  ?>

</section>
<!-- /Blog Section -->

<!-- proyek Section -->
<section id="proyek" class="proyek section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Proyek</h2>
    <p>Contoh proyek yang pernah saya kerjakan. Klik "Lihat" untuk detail.</p>
  </div>

  <!-- Proyek Cards -->
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

      <?php
      /* ===== PATH GAMBAR PROYEK ===== */
      $proyek_dir = $_SERVER['DOCUMENT_ROOT'] . '/pkl/PP/public/img/proyek/';
      $proyek_url = '/pkl/PP/public/img/proyek/';

      if (isset($query_proyek) && mysqli_num_rows($query_proyek) > 0):
        $delay = 100;
        $proyek_count = 0;

        while ($row = mysqli_fetch_assoc($query_proyek)):
          if (++$proyek_count > 3) break;

          $img_name = !empty($row['gambar']) ? basename($row['gambar']) : null;
          $img_file = $img_name ? $proyek_dir . $img_name : null;

          $img_src = ($img_file && file_exists($img_file))
            ? $proyek_url . $img_name
            : 'https://source.unsplash.com/1600x900/?web,app,ui';
      ?>

      <!-- Proyek Card -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
        <div class="card h-100 d-flex flex-column project-card">

          <a href="#"
             class="d-block"
             data-bs-toggle="modal"
             data-bs-target="#detailProyek-<?= $row['id'] ?>">
            <div class="ratio ratio-16x9">
              <img src="<?= $img_src ?>"
                   alt="<?= htmlspecialchars($row['judul']) ?>"
                   class="card-img-top w-100 h-100"
                   style="object-fit:cover;">
            </div>
          </a>

          <div class="meta px-3 pt-2 d-flex justify-content-between align-items-center text-muted small">
            <span><?= htmlspecialchars($row['pekerjaan'] ?? '-') ?></span>
            <span class="text-secondary">
              Tanggal: <?= htmlspecialchars($row['created_at'] ?? '-') ?>
            </span>
          </div>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>

            <p class="card-text">
              <?= substr(htmlspecialchars($row['deskripsi']), 0, 100) ?>...
            </p>

            <div class="mt-auto">
              <button class="btn btn-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#detailProyek-<?= $row['id'] ?>">
                Lihat
              </button>
            </div>
          </div>

        </div>
      </div>

      <?php
          $delay += 100;
        endwhile;
      else:
      ?>
        <div class="col-12 text-center">
          <p>Belum ada proyek yang dipublikasikan.</p>
        </div>
      <?php endif; ?>

    </div>

    <!-- Button Selengkapnya -->
    <div class="text-center mt-4">
      <button class="btn btn-outline-primary"
              data-bs-toggle="modal"
              data-bs-target="#modalListSemuaProyek">
        Selengkapnya
      </button>
    </div>
  </div>

  <!-- ===== MODAL LIST SEMUA PROYEK ===== -->
  <div class="modal fade" id="modalListSemuaProyek" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Semua Proyek</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <ul class="list-group list-group-flush">

            <?php
            if (isset($query_proyek) && mysqli_num_rows($query_proyek) > 0):
              mysqli_data_seek($query_proyek, 0);

              while ($p = mysqli_fetch_assoc($query_proyek)):
                $thumb_file = !empty($p['gambar'])
                  ? $proyek_dir . basename($p['gambar'])
                  : null;

                $thumb_url = ($thumb_file && file_exists($thumb_file))
                  ? $proyek_url . htmlspecialchars(basename($p['gambar']))
                  : 'https://source.unsplash.com/400x300/?project';
            ?>

            <li class="list-group-item d-flex align-items-center">
              <img src="<?= $thumb_url ?>"
                   alt="thumb"
                   class="rounded me-3"
                   style="width:88px;height:56px;object-fit:cover;">

              <div class="flex-grow-1">
                <div class="fw-bold"><?= htmlspecialchars($p['judul']) ?></div>
                <div class="small text-muted">
                  <?= date('d M Y', strtotime($p['created_at'] ?? 'now')) ?>
                  &middot;
                  <?= htmlspecialchars($p['pekerjaan'] ?? '') ?>
                </div>
              </div>

              <div class="ms-3">
                <button class="btn btn-sm btn-outline-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#detailProyek-<?= $p['id'] ?>"
                        data-bs-dismiss="modal">
                  Lihat
                </button>
              </div>
            </li>

            <?php endwhile; else: ?>
              <li class="list-group-item">Belum ada proyek.</li>
            <?php endif; ?>

          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- ===== MODAL DETAIL PROYEK ===== -->
  <?php
  if (isset($query_proyek)):
    mysqli_data_seek($query_proyek, 0);

    while ($m = mysqli_fetch_assoc($query_proyek)):
      $m_img_name = !empty($m['gambar']) ? basename($m['gambar']) : null;
      $m_img_file = $m_img_name ? $proyek_dir . $m_img_name : null;

      $m_img_src = ($m_img_file && file_exists($m_img_file))
        ? $proyek_url . $m_img_name
        : 'https://source.unsplash.com/1600x900/?web,app,ui';
  ?>

  <div class="modal fade" id="detailProyek-<?= $m['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Detail Proyek</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="row">

            <div class="col-md-5 text-center mb-3">
              <?php if ($m_img_file && file_exists($m_img_file)): ?>
                <img src="<?= $m_img_src ?>"
                     alt="<?= htmlspecialchars($m['judul']) ?>"
                     class="img-fluid rounded shadow-sm"
                     style="max-height:300px;object-fit:cover;">
              <?php else: ?>
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:200px;">
                  <span class="text-muted fst-italic">Tidak ada gambar</span>
                </div>
              <?php endif; ?>
            </div>

            <div class="col-md-7">
              <h4 class="fw-bold mb-1"><?= htmlspecialchars($m['judul']) ?></h4>

              <div class="mb-3">
                <span class="badge bg-secondary">
                  <?= htmlspecialchars($m['pekerjaan'] ?? '-') ?>
                </span>
                <span class="badge bg-warning text-dark">
                  Tanggal: <?= htmlspecialchars($m['created_at'] ?? '-') ?>
                </span>
              </div>

              <hr>

              <div class="project-deskripsi"
                   style="max-height:250px;overflow-y:auto;text-align:justify;">
                <?= nl2br(htmlspecialchars($m['deskripsi'])) ?>
              </div>
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>

      </div>
    </div>
  </div>

  <?php endwhile; endif; ?>

</section>
<!-- /PROYEK SECTION -->

    <!-- kontak Section -->
    <section id="kontak" class="kontak section">

  <div class="container section-title" data-aos="fade-up">
    <h2>kontak saya</h2>
    <p>Silakan hubungi saya untuk kolaborasi proyek atau pertanyaan seputar pengembangan web.</p>
  </div><div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

      <div class="col-lg-4">
        <div class="info-item d-flex flex-column justify-content-center align-items-center">
          <div class="icon-box">
            <i class="bi bi-geo-alt"></i>
          </div>
          <h3>Alamat</h3>
          <p><?= htmlspecialchars($about['kota'] ?? 'Gilangharjo, Pandak, Bantul, Yogyakarta 55761'); ?></p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="info-item d-flex flex-column justify-content-center align-items-center info-item-borders">
          <div class="icon-box">
            <i class="bi bi-telephone"></i>
          </div>
          <h3>Telepon</h3>
          <p>
            <?php if (!empty($about['telepon'])): ?>
              <a href="tel:<?= preg_replace('/\s+/', '', htmlspecialchars($about['telepon'])) ?>"><?= htmlspecialchars($about['telepon']) ?></a>
            <?php else: ?>
              <?= htmlspecialchars('+62 881 2667 695') ?>
            <?php endif; ?>
          </p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="info-item d-flex flex-column justify-content-center align-items-center">
          <div class="icon-box">
            <i class="bi bi-envelope"></i>
          </div>
          <h3>Email</h3>
          <p>
            <?php if (!empty($about['email'])): ?>
              <a href="mailto:<?= htmlspecialchars($about['email']) ?>"><?= htmlspecialchars($about['email']) ?></a>
            <?php else: ?>
              <?= htmlspecialchars('azzidan@example.com') ?>
            <?php endif; ?>
          </p>
        </div>
      </div>

    </div>

    <form action="/../../pkl/pp/pp_backend/pages/kontak/post.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="300">
      <div class="row gy-4">
        <div class="col-md-6">
          <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required="">
        </div>
        <div class="col-md-6">
          <input type="email" class="form-control" name="email" placeholder="Alamat Email" required="">
        </div>
        <div class="col-md-6">
          <input type="text" class="form-control" name="subject" placeholder="Subjek Pesan" required="">
        </div>
        <div class="col-md-6">
          <input type="text" class="form-control" name="telepon" placeholder="Telepon" required="">
        </div>
        <div class="col-md-12">
          <textarea class="form-control" name="message" rows="6" placeholder="Tulis Pesan Anda..." required=""></textarea>
        </div>
        <div class="col-md-12 text-center">
          <div class="loading">Memuat...</div>
          <div class="error-message"></div>
          <div class="sent-message">Pesan Anda telah terkirim. Terima kasih!</div>
          <button type="submit" class="btn-submit">Kirim Pesan</button>
        </div>
      </div>
      
    </form>
  </div>

    </section>```

</main>

<style>
.layanan-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 0.5rem 1rem rgba(255, 127, 0, 0.3) !important;
}

.layanan-card:hover .layanan-icon-box {
  background: #ff7f00 !important;
  border-color: #ff7f00 !important;
  color: #fff !important;
}

.layanan-card:hover .layanan-icon-box i {
  filter: brightness(0) invert(1);
}

.layanan-card:hover h5 {
  color: #ff7f00 !important;
}
</style>