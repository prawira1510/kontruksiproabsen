<?php
include 'config/koneksi.php';
header('Content-Type: application/json');

$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM absensi"))['t'];
$masuk = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM absensi WHERE status='Masuk'"))['t'];
$pulang = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM absensi WHERE status='Pulang'"))['t'];
$total_foto = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM galeri"))['t'];

echo json_encode([
    'total' => $total,
    'masuk' => $masuk,
    'pulang' => $pulang,
    'total_foto' => $total_foto
]);
?>