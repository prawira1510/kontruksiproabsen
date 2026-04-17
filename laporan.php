<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Laporan Absensi Kontraktor</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Card Utama */
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 25px 30px;
            color: white;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .header h1 i {
            font-size: 28px;
        }

        .header p {
            margin-top: 8px;
            opacity: 0.8;
            font-size: 13px;
        }

        /* Toolbar */
        .toolbar {
            padding: 15px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .info-stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #555;
        }

        .info-item i {
            font-size: 16px;
            color: #4CAF50;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-print {
            background: #2196f3;
            color: white;
        }

        .btn-pdf {
            background: #f44336;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* Tabel */
        .table-wrapper {
            padding: 0 30px 30px 30px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 700px;
        }

        th {
            background: #f5f7fa;
            color: #333;
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #e0e0e0;
            white-space: nowrap;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #555;
            white-space: nowrap;
        }

        tr:hover {
            background: #f9f9f9;
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .badge-hadir {
            background: #e8f5e9;
            color: #388e3c;
        }

        .badge-sakit {
            background: #fff3e0;
            color: #f57c00;
        }

        .badge-izin {
            background: #e3f2fd;
            color: #1976d2;
        }

        .badge-terlambat {
            background: #ffebee;
            color: #d32f2f;
        }

        /* Footer */
        .footer {
            padding: 15px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            font-size: 11px;
            color: #999;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px;
            color: #999;
        }

        .empty-state i {
            font-size: 50px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Loading state untuk PDF */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            flex-direction: column;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #4CAF50;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-text {
            color: white;
            margin-top: 15px;
            font-size: 14px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .toolbar, .btn-group, .btn, .btn-print, .btn-pdf, .loading-overlay {
                display: none !important;
            }
            
            .header {
                background: #4CAF50;
                padding: 15px;
            }
            
            .table-wrapper {
                padding: 0;
                overflow: visible;
            }
            
            th {
                background: #4CAF50 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .badge-hadir, .badge-sakit, .badge-izin, .badge-terlambat {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            table {
                min-width: auto;
            }
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }
            
            .header {
                padding: 15px 20px;
            }
            
            .header h1 {
                font-size: 16px;
            }
            
            .header h1 i {
                font-size: 20px;
            }
            
            .header p {
                font-size: 11px;
            }
            
            .toolbar {
                padding: 12px 20px;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-stats {
                width: 100%;
                justify-content: space-between;
            }
            
            .info-item {
                font-size: 11px;
            }
            
            .btn-group {
                width: 100%;
                justify-content: stretch;
            }
            
            .btn {
                flex: 1;
                justify-content: center;
                padding: 10px 12px;
                font-size: 12px;
            }
            
            .table-wrapper {
                padding: 0 20px 20px 20px;
            }
            
            th, td {
                padding: 8px;
                font-size: 11px;
            }
            
            .footer {
                padding: 12px 20px;
                font-size: 9px;
            }
        }

        /* Tablet Responsive */
        @media (min-width: 769px) and (max-width: 1024px) {
            .header h1 {
                font-size: 20px;
            }
            
            th, td {
                padding: 10px;
                font-size: 12px;
            }
            
            .btn {
                padding: 8px 14px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <!-- Header -->
        <div class="header">
            <h1>
                <i class="fas fa-file-alt"></i>
                Laporan Absensi Kontraktor
            </h1>
            <p><i class="fas fa-store"></i> Rubrik Eatery and Coffee | <i class="fas fa-building"></i> Antasari Place</p>
        </div>

        <!-- Toolbar -->
        <div class="toolbar">
            <div class="info-stats">
                <div class="info-item">
                    <i class="fas fa-database"></i>
                    <span>Total Data: <strong><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM absensi")) ?></strong></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-calendar"></i>
                    <span>Periode: Semua Data</span>
                </div>
            </div>
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-print">
                    <i class="fas fa-print"></i> Cetak / Print
                </button>
                <button onclick="exportToPDF()" class="btn btn-pdf">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </button>
            </div>
        </div>

        <!-- Loading Overlay -->
        <div id="loadingOverlay" class="loading-overlay">
            <div class="spinner"></div>
            <div class="loading-text">Sedang menyiapkan PDF...</div>
        </div>

        <!-- Tabel -->
        <div class="table-wrapper">
            <?php
            $data = mysqli_query($conn, "SELECT * FROM absensi ORDER BY id DESC");
            if(mysqli_num_rows($data) == 0) {
                echo '<div class="empty-state">
                        <i class="fas fa-folder-open"></i>
                        <p>Belum ada data absensi</p>
                      </div>';
            } else {
            ?>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama</th>
                        <th width="12%">Tanggal</th>
                        <th width="10%">Check In</th>
                        <th width="10%">Check Out</th>
                        <th width="12%">Keterangan</th>
                        <th width="31%">Lokasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    mysqli_data_seek($data, 0);
                    while($d = mysqli_fetch_array($data)):
                        $keterangan = isset($d['keterangan']) ? $d['keterangan'] : 'Hadir';
                        $badgeClass = 'badge-hadir';
                        if($keterangan == 'Sakit') $badgeClass = 'badge-sakit';
                        elseif($keterangan == 'Izin') $badgeClass = 'badge-izin';
                        elseif($keterangan == 'Terlambat') $badgeClass = 'badge-terlambat';
                    ?>
                    <tr>
                        <td style="text-align:center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td style="text-align:center"><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                        <td style="text-align:center"><?= date('H:i', strtotime($d['checkin_time'])) ?></td>
                        <td style="text-align:center"><?= $d['checkout_time'] ? date('H:i', strtotime($d['checkout_time'])) : '-' ?></td>
                        <td style="text-align:center"><span class="badge <?= $badgeClass ?>"><?= $keterangan ?></span></td>
                        <td><?= htmlspecialchars($d['lokasi']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php } ?>
        </div>

        <!-- Footer -->
        <div class="footer">
            <i class="fas fa-print"></i> Dicetak oleh: Sistem Absensi Kontraktor | 
            <i class="fas fa-clock"></i> <?= date('d/m/Y H:i:s') ?>
        </div>
    </div>
</div>

<script>
    function exportToPDF() {
        // Tampilkan loading
        var loadingOverlay = document.getElementById('loadingOverlay');
        loadingOverlay.classList.add('active');
        
        // Redirect ke export_pdf.php untuk download langsung
        window.location.href = 'export_pdf.php';
        
        // Sembunyikan loading setelah 3 detik (fallback)
        setTimeout(function() {
            loadingOverlay.classList.remove('active');
        }, 3000);
    }
    
    // Sembunyikan loading saat halaman selesai dimuat
    window.addEventListener('load', function() {
        var loadingOverlay = document.getElementById('loadingOverlay');
        loadingOverlay.classList.remove('active');
    });
</script>

</body>
</html>