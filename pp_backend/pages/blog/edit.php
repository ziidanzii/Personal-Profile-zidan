<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

// Ambil data dari database
$stmt = $mysqli->prepare("SELECT id, tanggal, penulis, judul, deskripsi, gambar FROM blog WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = trim($_POST['tanggal'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($tanggal === '') $errors[] = 'Tanggal harus diisi.';
    if ($penulis === '') $errors[] = 'Penulis harus diisi.';
    if ($judul === '') $errors[] = 'Judul harus diisi.';

    // handle gambar upload
    $gambar_name = $row['gambar'] ?? null;
    if (!empty($_FILES['gambar']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $file = $_FILES['gambar'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal.';
        } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed)) {
            $errors[] = 'Tipe gambar tidak diperbolehkan. Gunakan JPG, PNG, GIF atau WEBP.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 2MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newName = 'blog_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetDir = __DIR__ . '/../../../public/img/blog/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            if (move_uploaded_file($file['tmp_name'], $targetDir . $newName)) {
                if (!empty($gambar_name) && file_exists($targetDir . $gambar_name)) @unlink($targetDir . $gambar_name);
                $gambar_name = $newName;
            } else {
                $errors[] = 'Gagal memindahkan file gambar.';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE blog SET tanggal = ?, penulis = ?, judul = ?, deskripsi = ?, gambar = ? WHERE id = ?");
        $stmt->bind_param('sssssi', $tanggal, $penulis, $judul, $deskripsi, $gambar_name, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Blog berhasil diperbarui.';
            header('Location: index.php'); exit;
        } else {
            $errors[] = 'Gagal memperbarui: ' . $stmt->error;
        }
        $stmt->close();
    }
}
// Prepare safe form values for initial render
$form_tanggal = isset($_POST['tanggal']) ? trim((string)$_POST['tanggal']) : '';
if ($form_tanggal === '') {
    $srcTanggal = $row['tanggal'] ?? '';
    if (is_string($srcTanggal) && $srcTanggal !== '') {
        // Normalize to YYYY-MM-DD for input type="date"
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $srcTanggal)) {
            list($d, $m, $y) = explode('/', $srcTanggal);
            $form_tanggal = sprintf('%04d-%02d-%02d', (int)$y, (int)$m, (int)$d);
        } else {
            $ts = strtotime($srcTanggal);
            $form_tanggal = $ts ? date('Y-m-d', $ts) : $srcTanggal;
        }
    }
}

$form_penulis   = isset($_POST['penulis']) ? (string)$_POST['penulis'] : (string)($row['penulis'] ?? '');
$form_judul     = isset($_POST['judul']) ? (string)$_POST['judul'] : (string)($row['judul'] ?? '');
$form_deskripsi = isset($_POST['deskripsi']) ? (string)$_POST['deskripsi'] : (string)($row['deskripsi'] ?? '');
$publicBase = '/pkl/pp/public';
$currentImage = !empty($row['gambar']) ? basename((string)$row['gambar']) : '';
include __DIR__ . '/../../partials/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Blog</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Blog</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($e); ?></div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                              <input type="date" class="form-control" name="tanggal" 
                                  value="<?= htmlspecialchars($form_tanggal); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                              <input class="form-control" name="penulis" maxlength="100" 
                                  value="<?= htmlspecialchars($form_penulis); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                              <input class="form-control" name="judul" maxlength="255" 
                                  value="<?= htmlspecialchars($form_judul); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                              <textarea class="form-control" name="deskripsi" rows="6"><?= htmlspecialchars($form_deskripsi); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar (opsional, max 2MB)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*" />
                    <?php if (!empty($currentImage)): ?>
                        <div class="mt-2">
                            <img src="<?= $publicBase ?>/img/blog/<?= htmlspecialchars($currentImage); ?>" 
                                 style="max-width:240px;" class="rounded" />
                        </div>
                    <?php endif; ?>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>