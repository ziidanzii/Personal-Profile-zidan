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

if (isValidDate($start_date) && isValidDate($end_date)) {
    $where = "WHERE is_deleted = 0 AND created_at BETWEEN ? AND ?";
    $params = [$start_date . ' 00:00:00', $end_date . ' 23:59:59'];
    $types = 'ss';
}

if ($where === '') {
    $where = "WHERE is_deleted = 0";
}

$query = "SELECT * FROM kontak $where ORDER BY created_at DESC";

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
    header('Content-Disposition: attachment; filename="kontak_' . date('Y-m-d') . '.csv"');
    $output = fopen('php://output', 'w');
    fwrite($output, "\xEF\xBB\xBF");
    fputcsv($output, ['No', 'Tanggal', 'Nama', 'Email', 'Judul', 'Pesan']);
    $no = 1;
    if ($result && $result->num_rows > 0) {
        while ($data = $result->fetch_assoc()) {
            fputcsv($output, [$no++, date('d-m-Y H:i', strtotime($data['created_at'])), $data['nama'], $data['email'], $data['judul'], $data['pesan']]);
        }
    }
    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kontak - <?= date('d-m-Y') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ==========================================
           1. STYLE PRINT (SESUAI GAMBAR CONTOH)
           ========================================== */
        @media print {
            .screen-only { display: none !important; }
            body { 
                background: #fff !important; 
                margin: 0; padding: 10mm; 
                font-family: Arial, sans-serif;
            }
            .report-header {
                text-align: center;
                margin-bottom: 20px;
                border-bottom: 3px solid #000;
                padding-bottom: 10px;
            }
            .report-title { font-size: 22pt; font-weight: bold; text-transform: uppercase; }
            table { 
                width: 100%; border-collapse: collapse; 
                border: 2px solid #000;
            }
            th { 
                background: #e9ecef !important; 
                border: 1.5px solid #000;
                padding: 10px; font-weight: bold;
                text-transform: uppercase;
                font-size: 10pt;
            }
            td { 
                border: 1px solid #000; 
                padding: 8px; font-size: 10pt;
                vertical-align: top;
            }
            .text-bold { font-weight: bold; }
        }

        /* ==========================================
           2. STYLE SCREEN (ORANGE, PUTIH, HITAM)
           ========================================== */
        @media screen {
            body {
                background-color: #f8f9fa;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                margin: 0; padding: 30px;
            }
            .container { max-width: 1100px; margin: auto; }
            
            /* Navbar-style Control */
            .screen-only {
                background: #212529; /* Hitam */
                padding: 15px 25px;
                border-radius: 10px;
                margin-bottom: 25px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            .nav-brand { color: #fd7e14; font-weight: bold; font-size: 1.2rem; }
            
            /* Header */
            .report-header {
                background: #fff;
                padding: 40px;
                border-radius: 10px;
                border-top: 5px solid #fd7e14; /* Orange */
                text-align: center;
                margin-bottom: 30px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }
            .report-title { font-size: 24pt; font-weight: 800; color: #212529; margin: 0; }
            .report-date { color: #6c757d; margin-top: 10px; }

            /* Table Screen */
            .table-container {
                background: #fff;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            }
            table { width: 100%; border-collapse: collapse; }
            th {
                background: #000000; /* Orange */
                color: #fff;
                padding: 18px;
                text-align: left;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            td { padding: 15px 20px; border-bottom: 1px solid #eee; font-size: 14px; }
            tr:hover { background-color: #fffaf5; }
            .text-bold { font-weight: 700; color: #212529; }
            
            /* Buttons */
            .btn {
                padding: 10px 20px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 600;
                transition: 0.3s;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                border: none; cursor: pointer;
            }
            .btn-orange { background: #fd7e14; color: white; }
            .btn-orange:hover { background: #e66d0a; transform: translateY(-2px); }
            .btn-outline { border: 1px solid #495057; color: #adb5bd; }
            .btn-outline:hover { background: #343a40; color: white; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="screen-only">
        <div class="nav-brand"><i class="fas fa-database"></i> EXPORT CENTER</div>
        <div style="display: flex; gap: 10px;">
            <a href="index.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="export.php?format=excel<?= !empty($start_date) ? '&start='.$start_date.'&end='.$end_date : '' ?>" class="btn btn-outline"><i class="fas fa-file-excel"></i> CSV</a>
            <button onclick="window.print()" class="btn btn-orange"><i class="fas fa-print"></i> CETAK LAPORAN</button>
        </div>
    </div>

    <div class="report-header">
        <div class="report-title">LAPORAN DATA KONTAK</div>
        <div class="report-date">
            <i class="far fa-calendar-check"></i> Dicetak pada: <?= date('d F Y') ?>
            <?php if (isValidDate($start_date)): ?>
                <br>Periode: <strong><?= date('d/m/Y', strtotime($start_date)) ?></strong> s/d <strong><?= date('d/m/Y', strtotime($end_date)) ?></strong>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="40" style="text-align: center;">No</th>
                    <th width="130">Tanggal</th>
                    <th width="180">Nama Pengirim</th>
                    <th width="200">Email</th>
                    <th>Subjek & Pesan</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): 
                    $no = 1;
                    $result->data_seek(0);
                    while ($data = $result->fetch_assoc()): ?>
                <tr>
                    <td style="text-align: center;" class="text-bold"><?= $no++ ?></td>
                    <td style="color: #666;"><?= date('d/m/Y H:i', strtotime($data['created_at'])) ?></td>
                    <td class="text-bold"><?= htmlspecialchars($data['nama']) ?></td>
                    <td><?= htmlspecialchars($data['email']) ?></td>
                    <td>
                        <div class="text-bold" style="margin-bottom: 5px;"><?= htmlspecialchars($data['judul']) ?></div>
                        <div style="color: #444; font-size: 0.95em;"><?= nl2br(htmlspecialchars($data['pesan'])) ?></div>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 50px; color: #999;">
                        <i class="fas fa-inbox fa-3x" style="display:block; margin-bottom:10px;"></i>
                        Belum ada data pesan masuk.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>