<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { 
    header('Location: index.php'); 
    exit; 
}

$stmt = $mysqli->prepare("SELECT id, judul, icon, deskripsi FROM layanan WHERE id = ? LIMIT 1");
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
    $judul = trim($_POST['judul'] ?? '');
    if ($judul === '') $errors[] = 'Judul harus diisi.';

    // handle upload (single file stored in `icon`) or optional bootstrap icon class
    $icon_name = $row['icon'] ?? null;
    $deskripsi = trim($_POST['deskripsi'] ?? $row['deskripsi'] ?? '');
    $posted_class = trim($_POST['icon_class'] ?? '');
    
    if (!empty($_FILES['icon']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $file = $_FILES['icon'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal.';
        } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed)) {
            $errors[] = 'Tipe gambar tidak diperbolehkan. Gunakan JPG, PNG, GIF atau WEBP.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 2MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newName = 'layanan_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetDir = __DIR__ . '/../../../public/img/layanan/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            if (move_uploaded_file($file['tmp_name'], $targetDir . $newName)) {
                // remove old image if exists
                if (!empty($icon_name) && !preg_match('/\\bbi\\b|\\bbi\-/i', $icon_name) && file_exists($targetDir . $icon_name)) {
                    unlink($targetDir . $icon_name);
                }
                $icon_name = $newName;
            } else {
                $errors[] = 'Gagal memindahkan file gambar.';
            }
        }
    } elseif (!empty($posted_class)) {
        // normalize posted class and store it
        $posted_class = preg_replace('/[^a-z0-9\-\s]/i', '', $posted_class);
        $posted_class = trim($posted_class);
        if (preg_match('/^bi\-/i', $posted_class)) {
            $posted_class = 'bi ' . $posted_class;
        } elseif (!preg_match('/\bbi\b|\bbi\-/i', $posted_class)) {
            $posted_class = 'bi ' . $posted_class;
        }
        // Hapus file gambar lama jika ada
        if (!empty($row['icon']) && !preg_match('/\\bbi\\b|\\bbi\-/i', $row['icon'])) {
            $targetDir = __DIR__ . '/../../../public/img/layanan/';
            if (file_exists($targetDir . $row['icon'])) {
                unlink($targetDir . $row['icon']);
            }
        }
        $icon_name = substr($posted_class, 0, 100);
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE layanan SET judul = ?, icon = ?, deskripsi = ? WHERE id = ?");
        $stmt->bind_param('sssi', $judul, $icon_name, $deskripsi, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Layanan berhasil diperbarui.';
            header('Location: index.php'); 
            exit;
        } else {
            $errors[] = 'Gagal memperbarui: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// Precompute safe form values for rendering
$form_judul = isset($_POST['judul']) ? (string)$_POST['judul'] : (string)($row['judul'] ?? '');
$form_deskripsi = isset($_POST['deskripsi']) ? (string)$_POST['deskripsi'] : (string)($row['deskripsi'] ?? '');
$form_icon_class = '';
if (isset($_POST['icon_class'])) {
    $form_icon_class = (string)$_POST['icon_class'];
} elseif (isset($row['icon']) && preg_match('/\bbi\b|\bbi\-/i', $row['icon'])) {
    $form_icon_class = (string)$row['icon'];
}

// Mulai output HTML (pakai header/footer bersama supaya notifikasi muncul)
$base = $base ?? '/pkl/pp/pp_backend';
include __DIR__ . '/../../partials/header.php';
?>

<div class="container-fluid px-4 mt-4">
    <h1>Edit Layanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Layanan</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($e); ?></div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="judul" maxlength="150" 
                           value="<?= htmlspecialchars($form_judul); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <textarea class="form-control" name="deskripsi" rows="4"><?= htmlspecialchars($form_deskripsi); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bootstrap Icon Class (opsional)</label>
                    <input type="text" class="form-control" name="icon_class" 
                           placeholder="Contoh: bi bi-display atau bi-display" 
                           value="<?= htmlspecialchars($form_icon_class); ?>" />
                    <div class="form-text">Masukkan kelas ikon Bootstrap Icons atau unggah gambar di bawah. Unggahan file akan diprioritaskan jika ada.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Icon (opsional, JPG/PNG/GIF/WEBP, max 2MB)</label>
                    <input type="file" class="form-control" name="icon" accept="image/*" />
                    <?php if (!empty($row['icon']) && !preg_match('/\\bbi\\b|\\bbi\-/i', $row['icon'])): ?>
                        
                    <?php endif; ?>
                </div> 
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../partials/footer.php'; ?>

<!-- SCRIPT PREVIEW ICON & GAMBAR -->
<script>
// Preview icon class
document.addEventListener('DOMContentLoaded', function() {
    const iconClassInput = document.querySelector('input[name="icon_class"]');
    const iconPreview = document.createElement('div');
    iconPreview.className = 'mt-2 mb-3 p-3 border rounded bg-light';
    iconPreview.innerHTML = '<strong>Preview Icon:</strong> <span id="iconPreviewContent" class="ms-2"></span>';
    iconClassInput.parentNode.insertBefore(iconPreview, iconClassInput.nextSibling);
    
    iconClassInput.addEventListener('input', function() {
        const value = this.value.trim();
        const preview = document.getElementById('iconPreviewContent');
        if (value) {
            preview.innerHTML = `<i class="${value}" style="font-size: 2rem;"></i> <small class="text-muted ms-2">${value}</small>`;
        } else {
            preview.innerHTML = '<span class="text-muted">Tidak ada preview</span>';
        }
    });
    
    // Preview gambar yang diupload
    const fileInput = document.querySelector('input[name="icon"]');
    const imagePreview = document.createElement('div');
    imagePreview.className = 'mt-2 mb-3 p-3 border rounded bg-light';
    
    <?php if (!empty($row['icon']) && !preg_match('/\\bbi\\b|\\bbi\-/i', $row['icon'])): ?>
        // Jika sudah ada gambar, tampilkan yang lama
        imagePreview.innerHTML = `
            <div class="mb-2">
                <strong>Gambar Saat Ini:</strong><br>
                <img src="/pkl/pp/public/img/layanan/<?= htmlspecialchars($row['icon']); ?>" 
                     style="max-width: 100px; margin: 10px 0;" class="rounded img-thumbnail"><br>
                <small class="text-muted"><?= htmlspecialchars($row['icon']); ?></small>
            </div>
            <div class="mt-2">
                <strong>Preview Upload Baru:</strong><br>
                <img id="imagePreview" style="max-width: 100px; margin-top: 10px; display: none;">
                <div id="noNewUpload" class="text-muted mt-2">Belum ada upload baru</div>
            </div>
        `;
    <?php else: ?>
        // Jika tidak ada gambar atau icon class
        imagePreview.innerHTML = '<strong>Preview Gambar:</strong> <br><img id="imagePreview" style="max-width: 100px; margin-top: 10px; display: none;">';
        imagePreview.classList.add('d-none');
    <?php endif; ?>
    
    fileInput.parentNode.insertBefore(imagePreview, fileInput.nextSibling);
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const noNewUpload = document.getElementById('noNewUpload');
        const container = imagePreview;
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (noNewUpload) {
                    noNewUpload.style.display = 'none';
                }
                container.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        } else {
            if (preview) preview.style.display = 'none';
            if (noNewUpload) noNewUpload.style.display = 'block';
        }
    });
    
    // Trigger preview awal jika ada nilai di icon_class
    if (iconClassInput.value.trim()) {
        iconClassInput.dispatchEvent(new Event('input'));
    }
});
</script>