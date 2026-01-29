<?php
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/header.php';
include __DIR__ . '/../../partials/koneksi.php';

$rows = [];
if (isset($db_available) && $db_available) {
    $res = $mysqli->query("SELECT id, nama, email, telepon, judul, pesan, created_at, deleted_at FROM kontak WHERE is_deleted = 1 ORDER BY deleted_at DESC, created_at DESC");
    if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
}

$flash = $_SESSION['flash'] ?? null; 
if (isset($_SESSION['flash'])) unset($_SESSION['flash']);
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Sampah Kontak</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="../admin/index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Kontak</a></li>
        <li class="breadcrumb-item active">Sampah</li>
    </ol>

    <?php if ($flash): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($flash); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div><i class="fas fa-trash me-1"></i> Data di Sampah</div>
            <div>
                <button type="button" class="btn btn-warning btn-sm" id="emptyTrashBtn" onclick="emptyTrash()" title="Hapus semua pesan di sampah secara permanen" <?= empty($rows) ? 'disabled' : '' ?>>
                    <i class="fas fa-broom me-1"></i> Kosongkan Sampah
                </button>
            </div>
        </div>
        <div class="card-body">
            <form id="bulkDeleteForm" method="POST" action="bulk_delete_trash.php">
            <div class="mb-3" id="bulkActionBar" style="display:none;">
                <div class="d-flex gap-2 align-items-center">
                    <span id="selectedCount" class="text-muted">0 dipilih</span>
                    <button type="button" class="btn btn-success btn-sm" onclick="restoreSelected()" title="Mengembalikan pesan terpilih ke inbox">
                        <i class="fas fa-undo me-1"></i> Pulihkan
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="deleteTrashSelected()" title="Menghapus permanen pesan terpilih (tidak dapat dibatalkan)">
                        <i class="fas fa-trash me-1"></i> Hapus Permanen
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="clearAllCheckboxes()" title="Batal dan hapus semua pilihan">
                        <i class="fas fa-times me-1"></i> Batal
                    </button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle datatable">
                    <thead class="table-dark">
                        <tr>
                            <th width="40" class="text-center"><input type="checkbox" id="selectAll" title="Pilih semua"></th>
                         
                            <th>Pengirim</th>
                            <th>Subjek & Pesan</th>
                            <th width="150" class="text-center">Dihapus Pada</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php foreach ($rows as $i => $r): ?>
        <tr>
            <td class="text-center"><input type="checkbox" class="rowCheckbox" value="<?= $r['id'] ?>"></td>
            
            <td>
                <div class="fw-bold"><?= htmlspecialchars($r['nama'] ?? '') ?></div>
                <div class="text-muted small"><?= htmlspecialchars($r['email'] ?? '') ?></div>
                <div class="text-info small" style="font-size: 0.75rem;"><?= htmlspecialchars($r['telepon'] ?? '') ?></div>
            </td>
            <td>
                <div class="fw-bold text-dark"><?= htmlspecialchars($r['judul'] ?? '') ?></div>
                <div class="text-truncate text-muted" style="max-width: 300px;">
                    <?= htmlspecialchars($r['pesan'] ?? '') ?>
                </div>
            </td>
            <td class="text-center small">
                <div class="fw-bold text-dark"><?= $r['deleted_at'] ? date('d/m/Y', strtotime($r['deleted_at'])) : '-' ?><br></div>
                <span class="text-muted"><?= $r['deleted_at'] ? date('H:i', strtotime($r['deleted_at'])) . ' WIB' : '' ?></span>
            </td>
            <td class="text-center">
                <a href="restore.php?id=<?= $r['id'] ?>" class="btn btn-success btn-sm me-1" onclick="return confirm('Pulihkan pesan dari ' + <?= json_encode($r['nama']) ?> + '?')" title="Kembalikan ke inbox">
                    <i class="fas fa-undo"></i>
                </a>
                <a href="hapus.php?id=<?= $r['id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Hapus pesan dari <?= $r['nama'] ?>?')" 
                                       title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
                </table>
            </div>
            </form>
        </div>
    </div>
</div>
<script>
const selectAllCheckbox = document.getElementById('selectAll');
const rowCheckboxes = document.querySelectorAll('.rowCheckbox');
const bulkActionBar = document.getElementById('bulkActionBar');
const selectedCount = document.getElementById('selectedCount');

function updateBulkActionBar() {
    const checked = document.querySelectorAll('.rowCheckbox:checked').length;
    if (checked > 0) {
        bulkActionBar.style.display = 'block';
        selectedCount.textContent = checked + ' dipilih';
    } else {
        bulkActionBar.style.display = 'none';
    }
}

selectAllCheckbox.addEventListener('change', () => {
    rowCheckboxes.forEach(cb => cb.checked = selectAllCheckbox.checked);
    updateBulkActionBar();
});

rowCheckboxes.forEach(cb => {
    cb.addEventListener('change', () => {
        selectAllCheckbox.checked = Array.from(rowCheckboxes).every(c => c.checked);
        updateBulkActionBar();
    });
});

function deleteTrashSelected() {
    const selected = document.querySelectorAll('.rowCheckbox:checked');
    if (selected.length === 0) {
        alert('Pilih minimal satu data');
        return;
    }
    
    if (confirm('Hapus permanen ' + selected.length + ' pesan terpilih? Tindakan ini tidak dapat dibatalkan.')) {
        const ids = Array.from(selected).map(cb => cb.value);
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids';
        input.value = ids.join(',');
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'delete';
        document.getElementById('bulkDeleteForm').appendChild(input);
        document.getElementById('bulkDeleteForm').appendChild(actionInput);
        document.getElementById('bulkDeleteForm').submit();
    }
}

function restoreSelected() {
    const selected = document.querySelectorAll('.rowCheckbox:checked');
    if (selected.length === 0) {
        alert('Pilih minimal satu data');
        return;
    }
    
    if (confirm('Pulihkan ' + selected.length + ' pesan terpilih?')) {
        const ids = Array.from(selected).map(cb => cb.value);
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids';
        input.value = ids.join(',');
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'restore';
        document.getElementById('bulkDeleteForm').appendChild(input);
        document.getElementById('bulkDeleteForm').appendChild(actionInput);
        document.getElementById('bulkDeleteForm').submit();
    }
}

function clearAllCheckboxes() {
    rowCheckboxes.forEach(cb => cb.checked = false);
    selectAllCheckbox.checked = false;
    updateBulkActionBar();
}

function emptyTrash() {
    if (document.querySelectorAll('.rowCheckbox').length === 0) {
        alert('Tidak ada data di sampah');
        return;
    }
    
    // First confirmation
    if (!confirm('Kosongkan seluruh sampah? Semua pesan akan dihapus permanen.')) {
        return;
    }
    
    // Second confirmation for extra safety
    if (confirm('Ini adalah tindakan terakhir. Yakin akan menghapus semua? Data tidak dapat dipulihkan.')) {
        window.location.href = 'empty_trash.php';
    }
}

</script>

<?php include __DIR__ . '/../../partials/footer.php'; ?>
