<?php
// 1. LOGIKA PROSES DATA (WAJIB DI ATAS SEMUA OUTPUT)
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$errors = [];
// ensure kategori column exists
try {
    $c = $mysqli->query("SHOW COLUMNS FROM keahlian LIKE 'kategori'");
    if ($c && $c->num_rows == 0) {
        $mysqli->query("ALTER TABLE keahlian ADD COLUMN kategori VARCHAR(20) NOT NULL DEFAULT 'frontend'");
    }
} catch (Throwable $e) {}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skill = trim($_POST['skill'] ?? '');
    $persen = intval($_POST['persen'] ?? 0);
    $kategori = in_array($_POST['kategori'] ?? '', ['frontend','backend']) ? $_POST['kategori'] : 'frontend';

    if ($skill === '') $errors[] = 'Skill harus diisi.';
    if ($persen < 0 || $persen > 100) $errors[] = 'Persen harus antara 0 dan 100.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO keahlian (skill, persen, kategori) VALUES (?, ?, ?)");
        $stmt->bind_param('sis', $skill, $persen, $kategori);
        
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Keahlian berhasil ditambahkan.';
            // Redirect sekarang aman karena belum ada HTML yang dikirim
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
    <h1 class="mt-4">Tambah Keahlian</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Keahlian</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($e); ?></div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Skill</label>
                    <input class="form-control" name="skill" maxlength="100" 
                           value="<?= htmlspecialchars($_POST['skill'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Persen (%)</label>
                    <input type="number" class="form-control" name="persen" min="0" max="100" 
                           value="<?= htmlspecialchars($_POST['persen'] ?? 0); ?>" required />
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="frontend" <?= (($_POST['kategori'] ?? '') === 'frontend') ? 'selected' : '' ?>>Frontend</option>
                        <option value="backend" <?= (($_POST['kategori'] ?? '') === 'backend') ? 'selected' : '' ?>>Backend</option>
                    </select>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>