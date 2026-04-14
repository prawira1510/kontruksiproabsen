<?php
include 'config/koneksi.php';
header('Content-Type: application/json');

$query = mysqli_query($conn, "SELECT * FROM galeri ORDER BY created_at DESC");
$result = [];

while($row = mysqli_fetch_assoc($query)) {
    $result[] = [
        'id' => $row['id'],
        'nama' => htmlspecialchars($row['nama']),
        'foto_path' => $row['foto_path'],
        'lokasi' => htmlspecialchars($row['lokasi']),
        'type' => $row['type'],
        'created_at' => date('d/m/Y H:i:s', strtotime($row['created_at']))
    ];
}

echo json_encode($result);
?>