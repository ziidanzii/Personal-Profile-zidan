<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $mysqli->prepare("SELECT id, skill, persen, kategori FROM keahlian WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();
if (!$row) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skill = trim($_POST['skill'] ?? '');
    $persen = intval($_POST['persen'] ?? 0);
    $kategori = in_array($_POST['kategori'] ?? '', ['frontend','backend']) ? $_POST['kategori'] : 'frontend';

    if ($skill === '') $errors[] = 'Skill harus diisi.';
    if ($persen < 0 || $persen > 100) $errors[] = 'Persen harus antara 0 dan 100.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE keahlian SET skill = ?, persen = ?, kategori = ? WHERE id = ?");
        $stmt->bind_param('sisi', $skill, $persen, $kategori, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Keahlian berhasil diperbarui.';
            header('Location: index.php'); exit;
        } else {
            $errors[] = 'Gagal memperbarui: ' . $stmt->error;
        }
        $stmt->close();
    }
}
// Precompute safe form values for rendering
$form_skill     = isset($_POST['skill']) ? (string)$_POST['skill'] : (string)($row['skill'] ?? '');
$form_persen    = isset($_POST['persen']) ? (string)$_POST['persen'] : (string)($row['persen'] ?? '');
$form_kategori = isset($_POST['kategori']) ? (string)$_POST['kategori'] : (string)($row['kategori'] ?? 'frontend');

include __DIR__ . '/../../partials/header.php';
?>


<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Keahlian</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Keahlian</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php foreach ($errors as $e): ?><div class="alert alert-danger"><?php echo htmlspecialchars($e); ?></div><?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Skill</label>
                    <input class="form-control" name="skill" maxlength="100" value="<?php echo htmlspecialchars($form_skill); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Persen (%)</label>
                    <input type="number" class="form-control" name="persen" min="0" max="100" value="<?php echo htmlspecialchars($form_persen); ?>" required />
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="frontend" <?= ($form_kategori === 'frontend') ? 'selected' : '' ?>>Frontend</option>
                        <option value="backend" <?= ($form_kategori === 'backend') ? 'selected' : '' ?>>Backend</option>
                    </select>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>