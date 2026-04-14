<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'absenkontruksi';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');
?>