<?php include 'config/koneksi.php'; ?>

<?php
// Hitung statistik
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM absensi"))['t'];
$masuk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM absensi WHERE status='Masuk'"))['t'];
$pulang = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM absensi WHERE status='Pulang'"))['t'];
$total_foto = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM galeri"))['t'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    
    <title>Absensi Kontraktor - Smart Attendance</title>

    <!-- FAVICON -->
    <link rel="icon" type="image/png" href="img/logo_pt-cio.png">
    <link rel="shortcut icon" type="image/png" href="img/logo_pt-cio.png">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Hamburger Button untuk Mobile -->
<button class="hamburger" id="hamburger">
    <i class="fas fa-bars"></i>
</button>

<!-- Overlay untuk mobile -->
<div class="overlay" id="overlay"></div>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-hard-hat"></i>
        <h2>CIO Pro</h2>
        <button class="close-sidebar" id="closeSidebar">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <div class="menu">
        <a onclick="showPage('dashboard')" class="menu-item active">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span> 
        </a>
        <a onclick="showPage('absen')" class="menu-item">
            <i class="fas fa-camera"></i>
            <span>Absen</span>
        </a>
        <a onclick="showPage('galeri')" class="menu-item">
            <i class="fas fa-images"></i>
            <span>Galeri</span>
        </a>
        <a onclick="showPage('laporan')" class="menu-item">
            <i class="fas fa-file-alt"></i>
            <span>Laporan</span>
        </a>
        <a onclick="showPage('analytics')" class="menu-item">
            <i class="fas fa-chart-bar"></i>
            <span>Analytics</span>
        </a>
    </div>
</div>

<div class="content" id="content">
    <!-- Header Mobile -->
    <div class="mobile-header">
        <h2>Cipta Infra Optima Pro</h2>
    </div>

    <!-- DASHBOARD -->
    <div id="dashboard" class="page active">
        <!-- Stats Grid dengan Scroll Horizontal di Mobile -->
        <div class="stats-wrapper">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Absensi</h3>
                        <p class="stat-number"><?= $total ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Check In</h3>
                        <p class="stat-number"><?= $masuk ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Check Out</h3>
                        <p class="stat-number"><?= $pulang ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Foto</h3>
                        <p class="stat-number"><?= $total_foto ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3><i class="fas fa-history"></i> Riwayat Terbaru</h3>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Jam Check In</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent = mysqli_query($conn,"SELECT * FROM absensi ORDER BY id DESC LIMIT 5");
                        while($r = mysqli_fetch_array($recent)){
                            $keterangan = isset($r['keterangan']) ? $r['keterangan'] : 'Hadir';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($r['nama']) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['tanggal'])) ?></td>
                            <td><?= date('H:i:s', strtotime($r['checkin_time'])) ?></td>
                            <td><span class="badge badge-success"><?= htmlspecialchars($keterangan) ?></span></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ABSEN -->
    <div id="absen" class="page">
        <div class="card">
            <h3><i class="fas fa-camera-retro"></i> Form Absensi</h3>
            
            <div class="datetime-banner">
                <div class="date-time-info">
                    <div class="date-box">
                        <i class="fas fa-calendar-alt"></i>
                        <span id="tanggalHari"></span>
                    </div>
                    <div class="time-box">
                        <i class="fas fa-clock"></i>
                        <span id="jamSekarang"></span>
                    </div>
                </div>
                <div class="jam-kerja-info">
                    <i class="fas fa-info-circle"></i> Jam Kerja: 08:00 - 17:00
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" id="nama" placeholder="Masukkan nama lengkap" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Lokasi / Tempat</label>
                <input type="text" id="lokasi" placeholder="Lokasi kerja" class="form-control" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-info-circle"></i> Keterangan</label>
                <select id="keterangan" class="form-control">
                    <option value="Hadir">Hadir</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Izin">Izin</option>
                    <option value="Terlambat">Terlambat</option>
                </select>
            </div>

            <!-- Camera Section -->
            <div class="camera-section">
                <div class="camera-container">
                    <video id="video" autoplay playsinline muted class="camera-preview" style="display: none;"></video>
                    <canvas id="canvas" style="display: none;"></canvas>
                    <div id="fotoPreview" class="foto-preview" style="display: none;">
                        <img id="previewImg" alt="Preview Foto">
                        <button class="btn-remove-foto" onclick="removeFoto()">✕ Hapus Foto</button>
                    </div>
                </div>
                
                <div class="camera-controls">
                    <button class="btn-camera" onclick="openCam()">
                        <i class="fas fa-video"></i> Buka Kamera
                    </button>
                    <button class="btn-camera close" onclick="closeCam()">
                        <i class="fas fa-stop"></i> Tutup Kamera
                    </button>
                    <button class="btn-camera capture" onclick="ambilFoto()">
                        <i class="fas fa-camera"></i> Ambil Foto
                    </button>
                </div>
            </div>

            <input type="hidden" id="latitude" value="0">
            <input type="hidden" id="longitude" value="0">
            <input type="hidden" id="fotoData" value="">

            <div class="btn-group-absensi">
                <button class="btn-checkin" onclick="simpanAbsen('checkin')">
                    <i class="fas fa-sign-in-alt"></i> Check In
                </button>
                <button class="btn-checkout" onclick="simpanAbsen('checkout')">
                    <i class="fas fa-sign-out-alt"></i> Check Out
                </button>
            </div>
        </div>
    </div>

    <!-- GALERI FOTO -->
    <div id="galeri" class="page">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-images"></i> Galeri Foto Absensi</h3>
                <button class="btn-refresh" onclick="loadGaleri()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
            <div id="galleryGrid" class="gallery-grid">
                <div class="loading">Memuat foto...</div>
            </div>
        </div>
    </div>

    <!-- LAPORAN -->
    <div id="laporan" class="page">
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-file-alt"></i> Laporan Absensi</h3>
                <div class="action-buttons">
                    <button class="btn-action" onclick="window.location.href='laporan.php'">
                        <i class="fas fa-external-link-alt"></i> Buka Laporan Full
                    </button>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="data-table">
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
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($conn,"SELECT * FROM absensi ORDER BY id DESC LIMIT 10");
                        while($d = mysqli_fetch_array($data)){
                            $keterangan = isset($d['keterangan']) ? $d['keterangan'] : 'Hadir';
                            $badgeClass = 'badge-success';
                            if($keterangan == 'Sakit') $badgeClass = 'badge-warning';
                            elseif($keterangan == 'Izin') $badgeClass = 'badge-info';
                            elseif($keterangan == 'Terlambat') $badgeClass = 'badge-danger';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($d['nama']) ?></td>
                            <td><?= date('d/m/Y', strtotime($d['tanggal'])) ?></td>
                            <td><?= date('H:i:s', strtotime($d['checkin_time'])) ?></td>
                            <td><?= $d['checkout_time'] ? date('H:i:s', strtotime($d['checkout_time'])) : '-' ?></td>
                            <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($keterangan) ?></span></td>
                            <td><?= htmlspecialchars($d['lokasi']) ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ANALYTICS -->
    <div id="analytics" class="page">
        <div class="stats-wrapper">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total</h3>
                        <p class="stat-number"><?= $total ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Masuk</h3>
                        <p class="stat-number"><?= $masuk ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Pulang</h3>
                        <p class="stat-number"><?= $pulang ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h3><i class="fas fa-chart-bar"></i> Statistik Absensi</h3>
            <div class="chart-container">
                <canvas id="chart" style="max-height: 400px; width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/script.js"></script>

<script>
function showPage(page){
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById(page).classList.add('active');
    
    document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
    if(event && event.currentTarget) {
        event.currentTarget.classList.add('active');
    }
    
    if(page === 'galeri') {
        loadGaleri();
    }
    
    // Tutup sidebar di mobile setelah klik menu
    if(window.innerWidth <= 768) {
        closeSidebar();
    }
}

function loadGaleri() {
    fetch('get_galeri.php')
        .then(res => res.json())
        .then(data => {
            const galleryGrid = document.getElementById('galleryGrid');
            if(data.length === 0) {
                galleryGrid.innerHTML = '<div class="empty-gallery"><i class="fas fa-camera"></i><p>Belum ada foto</p></div>';
                return;
            }
            
            galleryGrid.innerHTML = data.map(item => `
                <div class="gallery-item" onclick="viewImage('${item.foto_path}')">
                    <img src="${item.foto_path}?t=${Date.now()}" alt="Foto Absensi">
                    <div class="gallery-info">
                        <p><i class="fas fa-user"></i> <strong>${item.nama}</strong></p>
                        <p><i class="fas fa-calendar"></i> ${item.created_at}</p>
                        <p><i class="fas fa-map-marker-alt"></i> ${item.lokasi}</p>
                        <span class="badge badge-${item.type === 'checkin' ? 'success' : 'danger'}">
                            <i class="fas fa-${item.type === 'checkin' ? 'sign-in-alt' : 'sign-out-alt'}"></i> 
                            ${item.type === 'checkin' ? 'Check In' : 'Check Out'}
                        </span>
                    </div>
                </div>
            `).join('');
        });
}

function viewImage(src) {
    const modal = document.createElement('div');
    modal.className = 'image-modal';
    modal.onclick = function() { this.remove(); };
    modal.innerHTML = `
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="close-modal" onclick="this.parentElement.parentElement.remove()">&times;</span>
            <img src="${src}">
        </div>
    `;
    document.body.appendChild(modal);
}

// Hamburger Menu Functions
function openSidebar() {
    document.getElementById('sidebar').classList.add('active');
    document.getElementById('overlay').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeSidebar() {
    document.getElementById('sidebar').classList.remove('active');
    document.getElementById('overlay').classList.remove('active');
    document.body.style.overflow = '';
}

// Event Listeners
document.getElementById('hamburger').addEventListener('click', openSidebar);
document.getElementById('closeSidebar').addEventListener('click', closeSidebar);
document.getElementById('overlay').addEventListener('click', closeSidebar);

// Close sidebar on resize if screen becomes desktop
window.addEventListener('resize', function() {
    if(window.innerWidth > 768) {
        closeSidebar();
        document.getElementById('sidebar').classList.remove('active');
    }
});

// Chart
const ctx = document.getElementById('chart').getContext('2d');
let chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Total Absensi', 'Check In', 'Check Out'],
        datasets: [{
            label: 'Jumlah',
            data: [<?= $total ?>, <?= $masuk ?>, <?= $pulang ?>],
            backgroundColor: [
                'rgba(54, 162, 235, 0.8)',
                'rgba(75, 192, 192, 0.8)',
                'rgba(255, 99, 132, 0.8)'
            ],
            borderRadius: 10
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { position: 'top' }
        }
    }
});
</script>

</body>
</html>