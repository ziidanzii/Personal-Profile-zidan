<?php 
// 1. MULAI SESSION & AUTH (Paling Atas)
include __DIR__ . '/../../partials/auth.php';
require_login();

// 2. KONEKSI DATABASE (Pindahkan ke atas sebelum Logic, karena Logic butuh $mysqli)
include __DIR__ . '/../../partials/koneksi.php';

$errors = [];

// 3. LOGIKA PENYIMPANAN DATA (Dipindah ke sini, SEBELUM ada output HTML/Header)
if (isset($_POST['save'])) {
    $nama = $_POST['nama'] ?? ''; 
    $pekerjaan = $_POST['pekerjaan'] ?? '';
    $tanggal_lahir = $_POST['tanggal_lahir'] ?: null;
    $instagram = $_POST['instagram'] ?? '';
    $telepon = $_POST['telepon'] ?? '';
    $kota = $_POST['kota'] ?? '';
    $email = $_POST['email'] ?? '';
    $perkenalan = $_POST['perkenalan'] ?? '';
    $link_cv = trim($_POST['link_cv'] ?? '');

    // Normalisasi Link CV
    if (!empty($link_cv) && !preg_match('#^https?://#i', $link_cv)) {
        $link_cv = 'https://' . $link_cv;
    }
    if (!empty($link_cv) && !filter_var($link_cv, FILTER_VALIDATE_URL)) {
        $errors[] = 'Link CV tidak valid. Gunakan URL lengkap (mis. https://...).';
    }

    // Handle Upload Gambar
    $gambar_name = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = __DIR__ . '/../../../public/img/tentang/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_name = 'about_' . time() . '.' . $ext;
        
        if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $targetDir . $gambar_name)) {
            $errors[] = "Gagal mengupload gambar.";
        }
    }

    if (isset($db_available) && $db_available && empty($errors)) {
        // Cek Kolom link_cv (Opsional)
        $col_check = $mysqli->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='about' AND COLUMN_NAME='link_cv' LIMIT 1");
        if (!$col_check || $col_check->num_rows === 0) {
            @ $mysqli->query("ALTER TABLE about ADD COLUMN link_cv VARCHAR(255) DEFAULT NULL");
        }

        // Query Insert/Update
        $sql = "INSERT INTO about (id, nama, pekerjaan, tanggal_lahir, instagram, telepon, kota, email, perkenalan, gambar, link_cv)
                VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                nama=VALUES(nama), pekerjaan=VALUES(pekerjaan), tanggal_lahir=VALUES(tanggal_lahir), 
                instagram=VALUES(instagram), telepon=VALUES(telepon), kota=VALUES(kota), 
                email=VALUES(email), perkenalan=VALUES(perkenalan), 
                gambar=IF(VALUES(gambar)='', gambar, VALUES(gambar)),
                link_cv=VALUES(link_cv)";
        
        $stmt = $mysqli->prepare($sql);
        $gFinal = $gambar_name ?: '';
        $stmt->bind_param('ssssssssss', $nama, $pekerjaan, $tanggal_lahir, $instagram, $telepon, $kota, $email, $perkenalan, $gFinal, $link_cv);
        
        if ($stmt->execute()) {
            // BERHASIL: Redirect (Sekarang aman karena belum ada HTML yang muncul)
            $_SESSION['flash'] = "Data profil berhasil diperbarui!";
            header("Location: index.php");
            exit; 
        } else {
            $errors[] = 'DB error: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// 4. BARU PANGGIL HEADER (HTML Output dimulai di sini)
include __DIR__ . '/../../partials/header.php';

// 5. LOAD DATA EXISTING (Untuk mengisi form)
$about = ['nama'=>'','pekerjaan'=>'','tanggal_lahir'=>'','instagram'=>'','telepon'=>'','kota'=>'','email'=>'','perkenalan'=>'','gambar'=>'default-profile.jpg', 'link_cv'=>''];
if (isset($db_available) && $db_available) {
    $res = $mysqli->query("SELECT * FROM about WHERE id = 1 LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) { $about = $row; }
}

// Precompute safe form values and normalize date for input type="date"
$form_nama = (string)($about['nama'] ?? '');
$form_pekerjaan = (string)($about['pekerjaan'] ?? '');
$form_tanggal_lahir = (string)($about['tanggal_lahir'] ?? '');
if ($form_tanggal_lahir !== '') {
    if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $form_tanggal_lahir)) {
        list($d, $m, $y) = explode('/', $form_tanggal_lahir);
        $form_tanggal_lahir = sprintf('%04d-%02d-%02d', (int)$y, (int)$m, (int)$d);
    } else {
        $ts = strtotime($form_tanggal_lahir);
        $form_tanggal_lahir = $ts ? date('Y-m-d', $ts) : $form_tanggal_lahir;
    }
}
$form_instagram = (string)($about['instagram'] ?? '');
$form_telepon = (string)($about['telepon'] ?? '');
$form_kota = (string)($about['kota'] ?? '');
$form_email = (string)($about['email'] ?? '');
$form_link_cv = (string)($about['link_cv'] ?? '');
$form_perkenalan = (string)($about['perkenalan'] ?? '');
?>

<div class="container-fluid px-4">
    <h2 class="mt-4">Edit Tentang Saya</h2>
    
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($err) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input class="form-control" name="nama" value="<?= htmlspecialchars($form_nama) ?>" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pekerjaan</label>
                            <input class="form-control" name="pekerjaan" value="<?= htmlspecialchars($form_pekerjaan) ?>" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Lahir</label>
                            <input type="date" class="form-control" name="tanggal_lahir" value="<?= htmlspecialchars($form_tanggal_lahir) ?>" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Instagram</label>
                            <input class="form-control" name="instagram" value="<?= htmlspecialchars($form_instagram) ?>" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Telepon</label>
                            <input class="form-control" name="telepon" value="<?= htmlspecialchars($form_telepon) ?>" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat</label>
                            <input class="form-control" name="kota" value="<?= htmlspecialchars($form_kota) ?>" />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($form_email) ?>" />
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Link CV (Google Drive / URL)</label>
                            <input type="url" class="form-control" name="link_cv" value="<?= htmlspecialchars($form_link_cv) ?>" placeholder="https://drive.google.com/..." />
                            <div class="form-text">Masukkan link publik.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Profil</label>
                            <input type="file" class="form-control" name="gambar" accept="image/*" />
                            <?php if (!empty($about['gambar'])): ?>
                                <img src="<?php echo '/pkl/pp/public/img/tentang/' . htmlspecialchars($about['gambar']); ?>" class="mt-2 rounded border" style="max-width:100px;" />
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Perkenalan Singkat</label>
                            <textarea name="perkenalan" class="form-control" rows="5"><?= htmlspecialchars($form_perkenalan) ?></textarea>
                        </div>
                        <button class="btn btn-primary px-4" type="submit" name="save">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                        <a href="index.php" class="btn btn-secondary px-4">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>