<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php'); exit;
}

// load
$stmt = $mysqli->prepare("SELECT id, judul, pekerjaan, deskripsi, gambar FROM proyek WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();
if (!$row) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $pekerjaan = trim($_POST['pekerjaan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($judul === '') $errors[] = 'Judul harus diisi.';
    if ($pekerjaan === '') $errors[] = 'Pekerjaan harus diisi.';

    // handle new upload
    $new_gambar = $row['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['gambar'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal.';
        } else {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Tipe file tidak diperbolehkan. Gunakan jpg, png, gif, atau webp.';
            } else {
                $newname = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                $dest = __DIR__ . '/../../../public/img/proyek/' . $newname;
                if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
                if (!move_uploaded_file($f['tmp_name'], $dest)) {
                    $errors[] = 'Gagal menyimpan file gambar.';
                } else {
                    // delete old file if exists
                    if (!empty($row['gambar'])) {
                        $oldpath = __DIR__ . '/../../../public/img/proyek/' . basename($row['gambar']);
                        if (file_exists($oldpath)) @unlink($oldpath);
                    }
                    $new_gambar = $newname;
                }
            }
        }
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE proyek SET judul = ?, pekerjaan = ?, deskripsi = ?, gambar = ? WHERE id = ?");
        $stmt->bind_param('ssssi', $judul, $pekerjaan, $deskripsi, $new_gambar, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Proyek berhasil diperbarui.';
            header('Location: index.php'); exit;
        } else {
            $errors[] = 'Gagal memperbarui: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Precompute safe form values for rendering
$form_judul     = isset($_POST['judul']) ? (string)$_POST['judul'] : (string)($row['judul'] ?? '');
$form_pekerjaan = isset($_POST['pekerjaan']) ? (string)$_POST['pekerjaan'] : (string)($row['pekerjaan'] ?? '');
$form_deskripsi = isset($_POST['deskripsi']) ? (string)$_POST['deskripsi'] : (string)($row['deskripsi'] ?? '');
$publicBase = '/pkl/pp/public';
$currentImage = !empty($row['gambar']) ? basename((string)$row['gambar']) : '';
?>

<?php
// Tampilkan header SETELAH proses untuk menghindari masalah header sudah terkirim
include __DIR__ . '/../../partials/header.php';
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Proyek</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Proyek</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php foreach ($errors as $e): ?><div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="judul" maxlength="255" value="<?php echo htmlspecialchars($form_judul); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>
                    <input class="form-control" name="pekerjaan" maxlength="255" value="<?php echo htmlspecialchars($form_pekerjaan); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="6"><?php echo htmlspecialchars($form_deskripsi); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Saat Ini</label>
                    <div>
                        <?php if (!empty($currentImage)): ?>
                            <img src="<?php echo $publicBase . '/img/proyek/' . htmlspecialchars($currentImage); ?>" class="rounded border" style="max-width:150px;object-fit:cover;" />
                        <?php else: ?>
                            <div class="text-muted">Tidak ada gambar.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Ganti Gambar (opsional)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*" />
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>