<?php
session_start();
include __DIR__ . '/../../partials/auth.php';
require_login();
include __DIR__ . '/../../partials/koneksi.php';

// 1. VALIDASI PARAMETER
$format = $_GET['format'] ?? 'html';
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

if (isValidDate($start_date) && isValidDate($end_date)) {
    $where = "WHERE created_at BETWEEN ? AND ?";
    $params = [$start_date . ' 00:00:00', $end_date . ' 23:59:59'];
    $types = 'ss';
}

$query = "SELECT * FROM keahlian $where ORDER BY skill ASC";

if (!empty($params)) {
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $mysqli->query($query);
}

// 2. EXPORT EXCEL (CSV)
if ($format === 'excel') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="keahlian_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF"); 
    fputcsv($output, ['No', 'Nama Skill', 'Kategori', 'Persen (%)', 'Dibuat Pada']);
    
    $no = 1;
    while ($data = $result->fetch_assoc()) {
        fputcsv($output, [
            $no++, 
            $data['skill'],
            ($data['kategori'] ?? 'frontend'),
            $data['persen'] . '%', 
            $data['created_at']
        ]);
    }
    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keahlian - <?= date('d-m-Y') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @media print {
            .screen-only { display: none !important; }
            body { background: #fff !important; margin: 0; padding: 10mm; font-family: Arial, sans-serif; }
            .report-header { text-align: center; margin-bottom: 20px; border-bottom: 3px solid #000; padding-bottom: 10px; }
            .report-title { font-size: 20pt; font-weight: bold; text-transform: uppercase; }
            table { width: 100%; border-collapse: collapse; border: 2px solid #000; }
            th { background: #e9ecef !important; border: 1.5px solid #000; padding: 10px; font-size: 10pt; }
            td { border: 1px solid #000; padding: 8px; font-size: 9pt; vertical-align: top; }
        }

        @media screen {
            body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; margin: 0; padding: 30px; }
            .container { max-width: 1100px; margin: auto; }
            .screen-only { background: #212529; padding: 15px 25px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
            .nav-brand { color: #fd7e14; font-weight: bold; font-size: 1.2rem; }
            .report-header { background: #fff; padding: 40px; border-radius: 10px; border-top: 5px solid #fd7e14; text-align: center; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
            .report-title { font-size: 24pt; font-weight: 800; color: #212529; margin: 0; }
            .table-container { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
            table { width: 100%; border-collapse: collapse; }
            th { background: #000; color: #fff; padding: 18px; text-align: left; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
            td { padding: 15px 20px; border-bottom: 1px solid #eee; font-size: 14px; }
            tr:hover { background-color: #fffaf5; }
            .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer; }
            .btn-orange { background: #fd7e14; color: white; }
            .btn-outline { border: 1px solid #495057; color: #adb5bd; }
            .text-bold { font-weight: 700; color: #212529; }
            .badge-percent { background: #eee; padding: 4px 8px; border-radius: 4px; font-size: 0.9em; color: #212529; font-weight: 700; border: 1px solid #ddd; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="screen-only">
        <div class="nav-brand"><i class="fas fa-tools"></i> KEAHLIAN EXPORT</div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="export.php?format=excel<?= !empty($start_date) ? '&start='.$start_date.'&end='.$end_date : '' ?>" class="btn btn-outline"><i class="fas fa-file-excel"></i> CSV</a>
            <button onclick="window.print()" class="btn btn-orange"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>
    </div>

    <div class="report-header">
        <div class="report-title">LAPORAN DATA KEAHLIAN</div>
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
                    <th width="250">Nama Skill</th>
                    <th width="120" style="text-align: center;">Penguasaan</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): 
                    $no = 1;
                    while ($data = $result->fetch_assoc()): ?>
                <tr>
                    <td style="text-align: center;" class="text-bold"><?= $no++ ?></td>
                    <td>
                        <div class="text-bold" style="font-size: 1.1em; color: #000000;">
                            <?= htmlspecialchars($data['skill']) ?>
                        </div>
                    </td>
                    <td style="text-align: center;">
                        <span class="badge-percent"><?= $data['persen'] ?>%</span>
                    </td>
                    
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="3" style="text-align: center; padding: 50px; color: #999;">
                        <i class="fas fa-info-circle fa-3x" style="display:block; margin-bottom:10px;"></i>
                        Belum ada data keahlian yang tersedia.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>