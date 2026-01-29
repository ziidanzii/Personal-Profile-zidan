<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

// load current hero (single row id=1)
$hero = null;
$stmt = $mysqli->prepare("SELECT id, greeting, nama, pekerjaan, gambar FROM hero WHERE id = 1 LIMIT 1");
if ($stmt) {
    $stmt->execute();
    $stmt->bind_result($hid, $hgreeting, $hnama, $hpekerjaan, $hgambar);
    if ($stmt->fetch()) {
        $hero = compact('hid','hgreeting','hnama','hpekerjaan','hgambar');
    }
    $stmt->close();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $greeting = trim($_POST['greeting'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $pekerjaan = trim($_POST['pekerjaan'] ?? '');

    if ($nama === '') $errors[] = 'Nama harus diisi.';

    // Handle image upload
    $image_name = $hero['hgambar'] ?? null;
    if (!empty($_FILES['gambar']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $file = $_FILES['gambar'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal.';
        } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed)) {
            $errors[] = 'Tipe gambar tidak diperbolehkan. Gunakan JPG, PNG, GIF atau WEBP.';
        } elseif ($file['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 3MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newName = 'hero_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetDir = __DIR__ . '/../../../public/img/hero/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            if (move_uploaded_file($file['tmp_name'], $targetDir . $newName)) {
                // remove old image (only after successful move)
                if (!empty($image_name) && file_exists($targetDir . $image_name)) @unlink($targetDir . $image_name);
                $image_name = $newName;
            } else {
                $errors[] = 'Gagal memindahkan file gambar.';
            }
        }
    }

    if (empty($errors)) {
        // upsert: insert if not exists else update
        $exists = $hero ? true : false;
        if ($exists) {
            $stmt = $mysqli->prepare("UPDATE hero SET greeting = ?, nama = ?, pekerjaan = ?, gambar = ? WHERE id = 1");
            $stmt->bind_param('ssss', $greeting, $nama, $pekerjaan, $image_name);
        } else {
            $stmt = $mysqli->prepare("INSERT INTO hero (greeting, nama, pekerjaan, gambar) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $greeting, $nama, $pekerjaan, $image_name);
        }
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Hero berhasil disimpan.';
            header('Location: ../admin/index.php'); exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . $stmt->error;
        }
        $stmt->close();
    }
}
// Precompute safe form values for rendering
$form_greeting  = isset($_POST['greeting']) ? (string)$_POST['greeting'] : (string)($hero['hgreeting'] ?? 'Hallo, Saya');
$form_nama      = isset($_POST['nama']) ? (string)$_POST['nama'] : (string)($hero['hnama'] ?? '');
$form_pekerjaan = isset($_POST['pekerjaan']) ? (string)$_POST['pekerjaan'] : (string)($hero['hpekerjaan'] ?? '');
include __DIR__ . '/../../partials/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Hero (Halaman Index)</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Hero</li>
    </ol>

    <?php foreach ($errors as $e): ?><div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Greeting (opsional)</label>
                    <input class="form-control" name="greeting" maxlength="50" value="<?php echo htmlspecialchars($form_greeting); ?>" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input class="form-control" name="nama" maxlength="150" value="<?php echo htmlspecialchars($form_nama); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>
                    <input class="form-control" name="pekerjaan" maxlength="100" value="<?php echo htmlspecialchars($form_pekerjaan); ?>" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Background Image (opsional, max 3MB)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*" />
                    <?php if (!empty($hero['hgambar'])): ?>
                        <div class="mt-2"><img src="<?php echo '/pkl/pp/public/img/hero/' . htmlspecialchars($hero['hgambar']); ?>" style="max-width:420px;" class="rounded border" /></div>
                    <?php endif; ?>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="../admin/index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>