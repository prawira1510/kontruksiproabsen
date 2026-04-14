<?php
include 'config/koneksi.php';
header('Content-Type: text/plain; charset=utf-8');

$data = json_decode(file_get_contents("php://input"));

if (!$data) {
    echo "Error: Invalid data";
    exit;
}

$nama = mysqli_real_escape_string($conn, $data->nama);
$lokasi = mysqli_real_escape_string($conn, $data->lokasi);
$keterangan = isset($data->keterangan) ? mysqli_real_escape_string($conn, $data->keterangan) : 'Hadir';
$lat = mysqli_real_escape_string($conn, $data->latitude);
$long = mysqli_real_escape_string($conn, $data->longitude);
$type = $data->type;

date_default_timezone_set('Asia/Jakarta');
$tanggal = date('Y-m-d');
$waktu = date('Y-m-d H:i:s');
$jam = date('H');

// Validasi jam untuk checkin minimal jam 8
if($type == "checkin" && $jam < 8) {
    echo "⚠️ Belum waktunya absen! Jam kerja dimulai pukul 08:00";
    exit;
}

// Buat folder uploads
$uploadDir = 'uploads/';
$galeriDir = $uploadDir . 'galeri/';

if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
if (!file_exists($galeriDir)) {
    mkdir($galeriDir, 0777, true);
}

// Proses foto
$foto = $data->foto;
$foto = str_replace('data:image/png;base64,', '', $foto);
$foto = str_replace(' ', '+', $foto);
$fotoData = base64_decode($foto);

$timestamp = time() . '_' . uniqid();
$namaFile = $uploadDir . $timestamp . '.png';
$namaFileGaleri = $galeriDir . $timestamp . '.png';

if(file_put_contents($namaFile, $fotoData)) {
    copy($namaFile, $namaFileGaleri);
} else {
    echo "Error: Gagal menyimpan foto";
    exit;
}

if ($type == "checkin") {
    // Cek sudah checkin hari ini
    $check = mysqli_query($conn, "SELECT id FROM absensi WHERE nama='$nama' AND tanggal='$tanggal'");
    if (mysqli_num_rows($check) > 0) {
        echo "Anda sudah melakukan check-in hari ini!";
        exit;
    }
    
    $query = "INSERT INTO absensi (nama, tanggal, checkin_time, foto_in, lokasi, latitude, longitude, status, keterangan) 
              VALUES ('$nama', '$tanggal', '$waktu', '$namaFile', '$lokasi', '$lat', '$long', 'Masuk', '$keterangan')";
    
    if (mysqli_query($conn, $query)) {
        // Simpan ke galeri
        $queryGaleri = "INSERT INTO galeri (nama, foto_path, lokasi, type, created_at) 
                        VALUES ('$nama', '$namaFileGaleri', '$lokasi', 'checkin', '$waktu')";
        mysqli_query($conn, $queryGaleri);
        echo "✅ Check-in berhasil! Selamat bekerja.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Cek sudah checkin hari ini
    $check = mysqli_query($conn, "SELECT id FROM absensi WHERE nama='$nama' AND tanggal='$tanggal' AND checkout_time IS NULL");
    if (mysqli_num_rows($check) == 0) {
        echo "Anda belum melakukan check-in hari ini!";
        exit;
    }
    
    $query = "UPDATE absensi SET checkout_time='$waktu', foto_out='$namaFile', status='Pulang' 
              WHERE nama='$nama' AND tanggal='$tanggal' AND checkout_time IS NULL";
    
    if (mysqli_query($conn, $query)) {
        // Simpan ke galeri
        $queryGaleri = "INSERT INTO galeri (nama, foto_path, lokasi, type, created_at) 
                        VALUES ('$nama', '$namaFileGaleri', '$lokasi', 'checkout', '$waktu')";
        mysqli_query($conn, $queryGaleri);
        echo "✅ Check-out berhasil! Hati-hati di jalan.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>