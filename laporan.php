<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Laporan Absensi</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    padding: 20px;
}

/* HEADER ATAS */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.top-left {
    font-size: 13px;
    color: #666;
}

.top-right {
    font-weight: bold;
    font-size: 14px;
}

/* CARD */
.card {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

/* JUDUL */
.title-center {
    text-align: center;
    margin-bottom: 20px;
}

.title-center h2 {
    margin-bottom: 5px;
    font-size: 22px;
}

.title-center p {
    font-size: 13px;
    color: #555;
}

/* BUTTON */
.btn {
    padding: 10px 18px;
    background: #2a5298;
    color: white;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    margin-bottom: 15px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    text-align: center;
}

th {
    background: #4CAF50;
    color: white;
    padding: 10px;
    font-size: 13px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    font-size: 13px;
}

tr:hover {
    background: #f9f9f9;
}

/* BADGE */
.badge {
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 11px;
}

.badge-success { background: #e8f5e9; color: #2e7d32; }
.badge-warning { background: #fff3e0; color: #ef6c00; }
.badge-info { background: #e3f2fd; color: #1565c0; }
.badge-danger { background: #ffebee; color: #c62828; }

/* PRINT */
@media print {

    body {
        background: white;
        padding: 0;
    }

    .btn {
        display: none;
    }

    .top-bar {
        margin-bottom: 10px;
    }

    .top-right {
        text-align: right;
        width: 100%;
    }

    .card {
        box-shadow: none;
        padding: 10px;
    }

    .title-center {
        margin-bottom: 15px;
    }

    th {
        background: #4CAF50 !important;
        color: white !important;
    }

    * {
        -webkit-print-color-adjust: exact;
    }
}

</style>
</head>

<body>

<div class="card">

    <!-- HEADER ATAS -->
    <div class="top-bar">
        <div class="top-left">
            <?= date('d/m/Y, H:i') ?>
        </div>
        <div class="top-right">
            Laporan Absensi
        </div>
    </div>

    <!-- JUDUL TENGAH -->
    <div class="title-center">
        <h2>LAPORAN ABSENSI KONTRAKTOR</h2>
        <p>Tanggal Cetak: <?= date('d/m/Y H:i:s') ?></p>
    </div>

    <!-- BUTTON -->
    <button onclick="window.print()" class="btn">
        <i class="fas fa-print"></i> Print / Save PDF
    </button>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Tanggal</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Keterangan</th>
                <th>Lokasi</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM absensi ORDER BY id DESC");

        if(mysqli_num_rows($data) == 0){
            echo "<tr><td colspan='7'>Belum ada data</td></tr>";
        }

        while($d = mysqli_fetch_array($data)){
            $ket = $d['keterangan'] ?? 'Hadir';

            $badge = 'badge-success';
            if($ket == 'Sakit') $badge = 'badge-warning';
            elseif($ket == 'Izin') $badge = 'badge-info';
            elseif($ket == 'Terlambat') $badge = 'badge-danger';
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($d['nama']) ?></td>
                <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                <td><?= date('H:i:s', strtotime($d['checkin_time'])) ?></td>
                <td><?= $d['checkout_time'] ? date('H:i:s', strtotime($d['checkout_time'])) : '-' ?></td>
                <td><span class="badge <?= $badge ?>"><?= $ket ?></span></td>
                <td><?= htmlspecialchars($d['lokasi']) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>