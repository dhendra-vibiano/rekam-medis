<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = (int)$_GET['id'];

// Cek apakah dokter sedang digunakan di pendaftaran
$cek = $koneksi->prepare("SELECT id FROM pendaftaran WHERE id_dokter = ? LIMIT 1");
$cek->bind_param("i", $id);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    $_SESSION['error'] = "Dokter tidak bisa dihapus karena sedang terdaftar di pendaftaran pasien.";
    header("Location: index.php");
    exit;
}

$stmt = $koneksi->prepare("DELETE FROM dokter WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php?pesan=hapus");
exit;
?>