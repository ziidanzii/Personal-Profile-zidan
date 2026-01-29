<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

$preset_icons = [
    'Instagram' => 'fa-brands fa-instagram',
    'Facebook'  => 'fa-brands fa-facebook',
    'Twitter/X' => 'fa-brands fa-x-twitter',
    'LinkedIn'  => 'fa-brands fa-linkedin',
    'YouTube'   => 'fa-brands fa-youtube',
    'WhatsApp'  => 'fa-brands fa-whatsapp',
    'TikTok'    => 'fa-brands fa-tiktok',
    'GitHub'    => 'fa-brands fa-github',
    'Behance'   => 'fa-brands fa-behance',
    'Dribbble'  => 'fa-brands fa-dribbble',
];

/* ================= VALIDASI ID ================= */
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

/* ================= LOAD DATA ================= */
$stmt = $mysqli->prepare("SELECT id, judul, icon, link FROM sosmed WHERE id = ? LIMIT 1");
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
    $link  = trim($_POST['link'] ?? '');
    $icon_class = trim($_POST['icon_class'] ?? '');

    if ($judul === '') {
        $errors[] = 'Judul harus diisi.';
    }

    if ($link === '') {
        $errors[] = 'Link harus diisi.';
    } elseif (!filter_var($link, FILTER_VALIDATE_URL)) {
        $errors[] = 'Link tidak valid.';
    }

    if (!empty($_POST['preset_icon']) && isset($preset_icons[$_POST['preset_icon']])) {
        $icon_class = $preset_icons[$_POST['preset_icon']];
    }

    if ($icon_class !== '') {
        $icon_class = preg_replace('/[^a-z0-9\-\s]/i', '', $icon_class);
        $icon_class = preg_replace('/\s+/', ' ', trim($icon_class));
    } else {
        $errors[] = 'Pilih ikon atau isi kode FontAwesome.';
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("UPDATE sosmed SET judul = ?, icon = ?, link = ? WHERE id = ?");
        $stmt->bind_param('sssi', $judul, $icon_class, $link, $id);

        if ($stmt->execute()) {
            $_SESSION['flash'] = 'Sosmed berhasil diperbarui.';
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan data.';
        }
        $stmt->close();
    }
}

$form_judul = isset($_POST['judul']) ? (string)$_POST['judul'] : (string)($row['judul'] ?? '');
$form_link  = isset($_POST['link'])  ? (string)$_POST['link']  : (string)($row['link']  ?? '');
$form_icon_class = isset($_POST['icon_class']) ? (string)$_POST['icon_class'] : (string)($row['icon'] ?? '');

include __DIR__ . '/../../partials/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Sosmed</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Sosmed</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
    <?php endforeach; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post">

                <!-- JUDUL -->
                <div class="mb-3">
                    <label class="form-label">Nama Sosmed</label>
                          <input type="text"
                              name="judul"
                              class="form-control"
                              value="<?= htmlspecialchars($form_judul) ?>"
                              required>
                </div>

                <!-- LINK -->
                <div class="mb-3">
                    <label class="form-label">Link URL</label>
                          <input type="url"
                              name="link"
                              class="form-control"
                              value="<?= htmlspecialchars($form_link) ?>"
                              required>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Pilih Ikon Populer</label>
                        <select class="form-select" name="preset_icon" id="presetIcon">
                            <option value="">-- Pilih Salah Satu (opsional) --</option>
                            <?php foreach ($preset_icons as $name => $cls): ?>
                                <option value="<?= htmlspecialchars($name) ?>" <?= (($_POST['preset_icon'] ?? '') === $name) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($name) ?> (<?= htmlspecialchars($cls) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Memilih opsi ini akan otomatis mengisi kode FontAwesome di bawah.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kode FontAwesome</label>
                        <input type="text" class="form-control" name="icon_class" id="iconClassInput"
                               placeholder="contoh: fa-brands fa-instagram"
                               value="<?= htmlspecialchars($form_icon_class); ?>" />
                        <div class="form-text">Gunakan ikon FontAwesome (brand).</div>
                        <div class="mt-2 p-3 border rounded bg-light">
                            <strong>Preview:</strong>
                            <span id="iconPreview" class="ms-2 text-dark" style="font-size:1.5rem;"></span>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('presetIcon');
    const input = document.getElementById('iconClassInput');
    const preview = document.getElementById('iconPreview');

    function renderPreview(val) {
        if (!preview) return;
        const cls = val.trim();
        if (cls) {
            preview.innerHTML = `<i class="${cls}"></i> <small class="text-muted ms-2">${cls}</small>`;
        } else {
            preview.innerHTML = '<span class="text-muted">Belum ada ikon</span>';
        }
    }

    if (select) {
        select.addEventListener('change', () => {
            const opt = select.value;
            if (opt && select.selectedOptions.length) {
                const text = select.selectedOptions[0].textContent;
                const match = text.match(/\((.*)\)/);
                if (match && match[1]) {
                    input.value = match[1];
                }
            }
            renderPreview(input.value);
        });
    }

    if (input) {
        input.addEventListener('input', () => renderPreview(input.value));
    }

    renderPreview(input ? input.value : '');
});
</script>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
