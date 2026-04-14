<?php
// Matikan semua error output
error_reporting(0);
ini_set('display_errors', 0);

// Mulai buffer
ob_start();

include 'config/koneksi.php';

// Load DomPDF dari vendor
require_once 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Buat HTML untuk PDF (sederhana agar tidak error)
$html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #4CAF50; color: white; padding: 8px; border: 1px solid #ddd; }
        td { padding: 6px; border: 1px solid #ddd; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN ABSENSI KONTRAKTOR</h2>
    <p style="text-align:center">Tanggal: ' . date('d/m/Y H:i:s') . '</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Keterangan</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
$data = mysqli_query($conn, "SELECT * FROM absensi ORDER BY id DESC");
while($row = mysqli_fetch_assoc($data)) {
    $keterangan = isset($row['keterangan']) ? $row['keterangan'] : 'Hadir';
    $html .= '<tr>
        <td class="text-center">' . $no++ . '</td>
        <td>' . htmlspecialchars($row['nama']) . '</td>
        <td class="text-center">' . date('d/m/Y', strtotime($row['tanggal'])) . '</td>
        <td class="text-center">' . date('H:i:s', strtotime($row['checkin_time'])) . '</td>
        <td class="text-center">' . ($row['checkout_time'] ? date('H:i:s', strtotime($row['checkout_time'])) : '-') . '</td>
        <td class="text-center">' . htmlspecialchars($keterangan) . '</td>
        <td>' . htmlspecialchars($row['lokasi']) . '</td>
    </tr>';
}

$html .= '</tbody></table>
    <p style="text-align:center; margin-top:20px;">Dicetak oleh: Sistem Absensi</p>
</body>
</html>';

// Bersihkan buffer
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

// Langsung download (Attachment = true)
$dompdf->stream("laporan_absensi_" . date('Ymd_His') . ".pdf", array("Attachment" => true));
exit;
?>