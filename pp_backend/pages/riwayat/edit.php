<?php
// 1. LOGIKA PROSES DATA (WAJIB DI ATAS SEMUA OUTPUT)
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php'); 
    exit;
}

// Load data awal
$stmt = $mysqli->prepare("SELECT id, tahun, pekerjaan, deskripsi FROM riwayat WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) { 
    header('Location: index.php'); 
    exit; 
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = trim($_POST['tahun'] ?? '');
    $pekerjaan = trim($_POST['pekerjaan'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($tahun === '') $errors[] = 'Tahun harus diisi.';
    if ($pekerjaan === '') $errors[] = 'Pekerjaan harus diisi.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE riwayat SET tahun = ?, pekerjaan = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param('sssi', $tahun, $pekerjaan, $deskripsi, $id);
        
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Riwayat berhasil diperbarui.';
            header('Location: index.php'); 
            exit;
        } else {
            $errors[] = 'Gagal memperbarui: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// 2. TAMPILAN (OUTPUT HTML DIMULAI DI SINI)
// Precompute safe form values for rendering
$form_tahun     = isset($_POST['tahun']) ? (string)$_POST['tahun'] : (string)($row['tahun'] ?? '');
$form_pekerjaan = isset($_POST['pekerjaan']) ? (string)$_POST['pekerjaan'] : (string)($row['pekerjaan'] ?? '');
$form_deskripsi = isset($_POST['deskripsi']) ? (string)$_POST['deskripsi'] : (string)($row['deskripsi'] ?? '');
include __DIR__ . '/../../partials/header.php'; 
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Riwayat</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Riwayat</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Tahun</label>
                          <input class="form-control" name="tahun" maxlength="50" 
                              value="<?php echo htmlspecialchars($form_tahun); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>
                          <input class="form-control" name="pekerjaan" maxlength="255" 
                              value="<?php echo htmlspecialchars($form_pekerjaan); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                          <textarea class="form-control" name="deskripsi" rows="6"><?php echo htmlspecialchars($form_deskripsi); ?></textarea>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>