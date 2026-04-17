<?php
// Matikan semua error output
error_reporting(0);
ini_set('display_errors', 0);

ob_start();
include 'config/koneksi.php';

// Load DomPDF
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// HTML untuk PDF
$html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi Kontraktor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: "Arial", sans-serif;
            padding: 15px;
            font-size: 10px;
        }
        h2 {
            text-align: center;
            font-size: 16px;
            margin-bottom: 5px;
            color: #333;
        }
        .subtitle {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-bottom: 3px;
        }
        .date-printed {
            text-align: center;
            font-size: 9px;
            color: #999;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background: #4CAF50;
            color: white;
            padding: 8px 6px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
        }
        td {
            padding: 6px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 9px;
        }
        .text-left {
            text-align: left;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        .badge-hadir { color: #388e3c; font-weight: bold; }
        .badge-sakit { color: #f57c00; font-weight: bold; }
        .badge-izin { color: #1976d2; font-weight: bold; }
        .badge-terlambat { color: #d32f2f; font-weight: bold; }
    </style>
</head>
<body>
    <h2>LAPORAN ABSENSI KONTRAKTOR</h2>
    <div class="subtitle">Rubrik Eatery and Coffee & Antasari Place</div>
    <div class="date-printed">Tanggal Cetak: ' . date('d/m/Y H:i:s') . '</div>
    
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama</th>
                <th width="12%">Tanggal</th>
                <th width="10%">Check In</th>
                <th width="10%">Check Out</th>
                <th width="10%">Keterangan</th>
                <th width="33%">Lokasi</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$data = mysqli_query($conn, "SELECT * FROM absensi ORDER BY id DESC");

if(mysqli_num_rows($data) == 0) {
    $html .= '<tr><td colspan="7" style="text-align: center;">Belum ada数据</span></td></tr>';
}

while($row = mysqli_fetch_assoc($data)) {
    $keterangan = isset($row['keterangan']) ? $row['keterangan'] : 'Hadir';
    
    $badgeClass = '';
    if($keterangan == 'Hadir') $badgeClass = 'badge-hadir';
    elseif($keterangan == 'Sakit') $badgeClass = 'badge-sakit';
    elseif($keterangan == 'Izin') $badgeClass = 'badge-izin';
    elseif($keterangan == 'Terlambat') $badgeClass = 'badge-terlambat';
    
    $html .= '<tr>
        <td style="text-align:center">' . $no++ . '</td>
        <td class="text-left">' . htmlspecialchars($row['nama']) . '</td>
        <td style="text-align:center">' . date('d/m/Y', strtotime($row['tanggal'])) . '</td>
        <td style="text-align:center">' . date('H:i', strtotime($row['checkin_time'])) . '</td>
        <td style="text-align:center">' . ($row['checkout_time'] ? date('H:i', strtotime($row['checkout_time'])) : '-') . '</td>
        <td style="text-align:center"><span class="' . $badgeClass . '">' . htmlspecialchars($keterangan) . '</span></td>
        <td class="text-left">' . htmlspecialchars($row['lokasi']) . '</td>
    </tr>';
}

$html .= '
        </tbody>
    </table>
    <div class="footer">
        Dicetak oleh: Sistem Absensi Kontraktor | Total: ' . mysqli_num_rows($data) . ' data
    </div>
</body>
</html>';

ob_end_clean();

// Konfigurasi DomPDF
$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// Download langsung
$dompdf->stream("laporan_absensi_" . date('Ymd_His') . ".pdf", array("Attachment" => true));
exit;
?>