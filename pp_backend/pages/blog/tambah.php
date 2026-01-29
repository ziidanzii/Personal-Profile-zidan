<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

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
    $gambar_name = null;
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
            $gambar_name = 'blog_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            // store images in the public folder so frontend can access them
            $targetDir = __DIR__ . '/../../../public/img/blog/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            if (!move_uploaded_file($file['tmp_name'], $targetDir . $gambar_name)) {
                $errors[] = 'Gagal memindahkan file gambar.';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO blog (tanggal, penulis, judul, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $tanggal, $penulis, $judul, $deskripsi, $gambar_name);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Blog berhasil ditambahkan.';
            header('Location: index.php'); exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . $stmt->error;
            // remove uploaded file from public folder if DB save fails
            if ($gambar_name && file_exists(__DIR__ . '/../../../public/img/blog/' . $gambar_name)) unlink(__DIR__ . '/../../../public/img/blog/' . $gambar_name);
        }
        $stmt->close();
    }
}
include __DIR__ . '/../../partials/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Blog</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Blog</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    <?php foreach ($errors as $e): ?><div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?php echo htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input class="form-control" name="penulis" maxlength="100" value="<?php echo htmlspecialchars($_POST['penulis'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="judul" maxlength="255" value="<?php echo htmlspecialchars($_POST['judul'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="6"><?php echo htmlspecialchars($_POST['deskripsi'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar (opsional, max 2MB)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*" />
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>