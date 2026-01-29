<?php
// 1. LOGIKA PEMROSESAN (WAJIB PALING ATAS)
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($judul === '') $errors[] = 'Judul harus diisi.';

    // Handle icon input: file upload (preferred) or optional bootstrap icon class
    $icon_name = null;
    $icon_class = trim($_POST['icon_class'] ?? '');

    // sanitize & normalize icon class when provided
    if ($icon_class !== '') {
        $icon_class = preg_replace('/[^a-z0-9\-\s]/i', '', $icon_class);
        $icon_class = trim($icon_class);
        if (preg_match('/^bi\-/i', $icon_class)) {
            $icon_class = 'bi ' . $icon_class;
        } elseif (!preg_match('/\bbi\b|\bbi\-/i', $icon_class)) {
            // be permissive: prefix "bi " if user didn't provide it
            $icon_class = 'bi ' . $icon_class;
        }
    }

    // If a file was uploaded, use it (overrides icon_class)
    if (!empty($_FILES['icon']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $file = $_FILES['icon'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload gambar gagal.';
        } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed)) {
            $errors[] = 'Tipe gambar tidak diperbolehkan.';
        } elseif ($file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Ukuran gambar maksimal 2MB.';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $icon_name = 'layanan_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            // store layanan icons in public so frontend can serve them
            $targetDir = __DIR__ . '/../../../public/img/layanan/';
            if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            if (!move_uploaded_file($file['tmp_name'], $targetDir . $icon_name)) {
                $errors[] = 'Gagal memindahkan file gambar.';
            }
        }
    } elseif (!empty($icon_class)) {
        // use normalized class string (store in DB as icon identifier)
        $icon_name = substr($icon_class, 0, 100);
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO layanan (judul, icon, deskripsi) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $judul, $icon_name, $deskripsi);
        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Layanan berhasil ditambahkan.';
            // Redirect sekarang akan bekerja karena belum ada HTML yang dikirim
            header('Location: index.php'); 
            exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . $stmt->error;
        }
        $stmt->close();
    }
}

// 2. MULAI OUTPUT HTML (gunakan header & footer bersama agar notifikasi muncul)
$base = $base ?? '/pkl/pp/pp_backend';
include __DIR__ . '/../../partials/header.php';
?>

<div class="container-fluid px-4 mt-4">
    <h1>Tambah Layanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Layanan</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($e); ?></div>
    <?php endforeach; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="judul" value="<?= htmlspecialchars($_POST['judul'] ?? ''); ?>" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi (opsional)</label>
                    <textarea class="form-control" name="deskripsi" rows="4"><?= htmlspecialchars($_POST['deskripsi'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bootstrap Icon Class (opsional)</label>
                    <input type="text" class="form-control" name="icon_class" placeholder="Contoh: bi bi-display atau bi-display" value="<?= htmlspecialchars($_POST['icon_class'] ?? '') ?>" />
                    <div class="form-text">Masukkan kelas ikon Bootstrap Icons atau unggah gambar di bawah. Unggahan file akan diprioritaskan jika ada.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Icon</label>
                    <input type="file" class="form-control" name="icon" accept="image/*" />
                </div> 
                <button class="btn btn-primary">Simpan</button>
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
    imagePreview.className = 'mt-2 mb-3 p-3 border rounded bg-light d-none';
    imagePreview.innerHTML = '<strong>Preview Gambar:</strong> <br><img id="imagePreview" style="max-width: 100px; margin-top: 10px;">';
    fileInput.parentNode.insertBefore(imagePreview, fileInput.nextSibling);
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const container = imagePreview;
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        } else {
            container.classList.add('d-none');
        }
    });
    
    // Trigger preview awal jika ada nilai di icon_class
    if (iconClassInput.value.trim()) {
        iconClassInput.dispatchEvent(new Event('input'));
    }
});
</script>