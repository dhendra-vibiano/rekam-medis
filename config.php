<?php
// config.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'rekam_medis';

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Fungsi bantu: generate nomor RM
function generateNoRM($koneksi) {
    $sql = "SELECT MAX(no_rm) as last FROM pasien";
    $result = $koneksi->query($sql);
    $row = $result->fetch_assoc();
    $lastNo = $row['last'] ?? 'RM00000';
    $number = (int)substr($lastNo, 2) + 1;
    return 'RM' . str_pad($number, 5, '0', STR_PAD_LEFT);
}

// Fungsi bantu: generate nomor antrian hari ini
function generateNoAntrian($koneksi, $tanggal) {
    $sql = "SELECT MAX(no_antrian) as max FROM pendaftaran WHERE tanggal = '$tanggal'";
    $result = $koneksi->query($sql);
    $row = $result->fetch_assoc();
    return ($row['max'] ?? 0) + 1;
}
?>