<?php
session_start();
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

// **AMBIL & VALIDASI PARAMETER**
$format = $_GET['format'] ?? 'html';
$format = in_array($format, ['excel', 'html']) ? $format : 'html';
$start_date = $_GET['start'] ?? '';
$end_date = $_GET['end'] ?? '';

function isValidDate($date) {
    if (empty($date)) return false;
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

$where = '';
$params = [];
$types = '';

// Jika ada filter tanggal (asumsi ada kolom created_at atau menggunakan filter ID)
if (isValidDate($start_date) && isValidDate($end_date)) {
    $where = "WHERE created_at BETWEEN ? AND ?";
    $params = [$start_date . ' 00:00:00', $end_date . ' 23:59:59'];
    $types = 'ss';
}

$query = "SELECT * FROM proyek $where ORDER BY id DESC";

if (!empty($params)) {
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query($query);
}

// **EXPORT EXCEL (CSV)**
if ($format === 'excel') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="proyek_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF"); // BOM untuk Excel agar support UTF-8
    fputcsv($output, ['No', 'Judul Proyek', 'Bidang Pekerjaan', 'Deskripsi', 'Nama File Gambar']);
    $no = 1;
    if ($result && $result->num_rows > 0) {
        while ($data = $result->fetch_assoc()) {
            fputcsv($output, [
                $no++, 
                $data['judul'], 
                $data['pekerjaan'], 
                strip_tags($data['deskripsi']), 
                $data['gambar']
            ]);
        }
    }
    fclose($output);
    exit;
}

// Jalur gambar proyek (Penting: naik 3 tingkat)
$img_path = "../../../public/img/proyek/"; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Proyek - <?= date('d-m-Y') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ==========================================
           1. STYLE PRINT
           ========================================== */
        @media print {
            .screen-only { display: none !important; }
            body { background: #fff !important; margin: 0; padding: 10mm; font-family: Arial, sans-serif; }
            .report-header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #000; padding-bottom: 10px; }
            .report-title { font-size: 20pt; font-weight: bold; text-transform: uppercase; }
            table { width: 100%; border-collapse: collapse; border: 2px solid #000; }
            th { background: #e9ecef !important; border: 1.5px solid #000; padding: 10px; font-size: 10pt; text-transform: uppercase; }
            td { border: 1px solid #000; padding: 8px; font-size: 9pt; vertical-align: top; }
            .img-thumb { width: 80px; height: 60px; object-fit: cover; }
        }

        /* ==========================================
           2. STYLE SCREEN (ORANGE & HITAM)
           ========================================== */
        @media screen {
            body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 30px; }
            .container { max-width: 1100px; margin: auto; }
            .screen-only { background: #212529; padding: 15px 25px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
            .nav-brand { color: #fd7e14; font-weight: bold; font-size: 1.2rem; }
            .report-header { background: #fff; padding: 40px; border-radius: 10px; border-top: 5px solid #fd7e14; text-align: center; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
            .report-title { font-size: 24pt; font-weight: 800; color: #212529; margin: 0; }
            .table-container { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
            table { width: 100%; border-collapse: collapse; }
            th { background: #000000; color: #fff; padding: 18px; text-align: left; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
            td { padding: 15px 20px; border-bottom: 1px solid #eee; font-size: 14px; }
            tr:hover { background-color: #fffaf5; }
            .img-thumb { width: 100px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
            .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer; }
            .btn-orange { background: #fd7e14; color: white; }
            .btn-outline { border: 1px solid #495057; color: #adb5bd; }
            .btn-orange:hover { background: #e66d0a; transform: translateY(-2px); }
            .text-bold { font-weight: 700; color: #212529; }
            .badge-job { background: #eee; padding: 4px 8px; border-radius: 4px; font-size: 0.8em; color: #555; font-weight: 600; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="screen-only">
        <div class="nav-brand"><i class="fas fa-folder-open"></i> PROJECT EXPORT</div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="export.php?format=excel<?= !empty($start_date) ? '&start='.$start_date.'&end='.$end_date : '' ?>" class="btn btn-outline"><i class="fas fa-file-excel"></i> CSV</a>
            <button onclick="window.print()" class="btn btn-orange"><i class="fas fa-print"></i> Cetak Proyek</button>
        </div>
    </div>

    <div class="report-header">
        <div class="report-title">LAPORAN DATA PROYEK</div>
        <div style="color: #6c757d; margin-top: 10px;">
            <i class="far fa-calendar-alt"></i> Tanggal Cetak: <?= date('d F Y') ?>
            <?php if (isValidDate($start_date)): ?>
                <br>Periode: <strong><?= date('d/m/Y', strtotime($start_date)) ?></strong> s/d <strong><?= date('d/m/Y', strtotime($end_date)) ?></strong>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="50" style="text-align: center;">No</th>
                    <th width="120" style="text-align: center;">Visual</th>
                    <th>Detail Proyek</th>
                    <th width="200">Bidang Pekerjaan</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): 
                    $no = 1;
                    while ($data = $result->fetch_assoc()): ?>
                <tr>
                    <td style="text-align: center;" class="text-bold"><?= $no++ ?></td>
                    <td style="text-align: center;">
                        <?php if (!empty($data['gambar']) && file_exists($img_path . $data['gambar'])): ?>
                            <img src="<?= $img_path . $data['gambar'] ?>" class="img-thumb">
                        <?php else: ?>
                            <div style="font-size: 10px; color: #ccc; font-style: italic;">No Image</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="text-bold" style="font-size: 1.1em; color: #000000; margin-bottom: 5px;">
                            <?= htmlspecialchars($data['judul']) ?>
                        </div>
                        <div style="color: #666; font-size: 0.9em; line-height: 1.5;">
                            <?= nl2br(htmlspecialchars($data['deskripsi'])) ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge-job"><?= htmlspecialchars($data['pekerjaan']) ?></span>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 50px; color: #999;">
                        <i class="fas fa-tasks fa-3x" style="display:block; margin-bottom:10px;"></i>
                        Belum ada data proyek yang tersedia.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>