<?php
// 1. LOGIKA PROSES DATA (HARUS PALING ATAS, SEBELUM OUTPUT APAPUN)
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = trim($_POST['tahun'] ?? '');
    $pekerjaan = trim($_POST['pekerjaan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($tahun === '') $errors[] = 'Tahun harus diisi.';
    if ($pekerjaan === '') $errors[] = 'Pekerjaan harus diisi.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO riwayat (tahun, pekerjaan, deskripsi) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $tahun, $pekerjaan, $deskripsi);
        
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Riwayat berhasil ditambahkan.';
            // Pengalihan halaman akan berhasil di sini karena belum ada HTML dikirim
            header('Location: index.php'); 
            exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// 2. TAMPILAN (OUTPUT HTML DIMULAI DI SINI)
include __DIR__ . '/../../partials/header.php'; 
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Riwayat</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Riwayat</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($e); ?></div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                    <input class="form-control" name="tahun" maxlength="50" 
                           value="<?= htmlspecialchars($_POST['tahun'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>
                    <input class="form-control" name="pekerjaan" maxlength="255" 
                           value="<?= htmlspecialchars($_POST['pekerjaan'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="6"><?= htmlspecialchars($_POST['deskripsi'] ?? ''); ?></textarea>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>