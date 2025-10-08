<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'dokter'])) {
    header("Location: ../login.php");
    exit;
}

$id_pendaftaran = (int)$_GET['id'];

// Cek apakah status sudah "diperiksa"
$stmt = $koneksi->prepare("SELECT status FROM pendaftaran WHERE id = ?");
$stmt->bind_param("i", $id_pendaftaran);
$stmt->execute();
$status = $stmt->get_result()->fetch_assoc()['status'];

if ($status != 'diperiksa') {
    $_SESSION['error'] = "Status pendaftaran belum 'diperiksa'.";
    header("Location: index.php");
    exit;
}

// Update status jadi "selesai"
$stmt = $koneksi->prepare("UPDATE pendaftaran SET status = 'selesai' WHERE id = ?");
$stmt->bind_param("i", $id_pendaftaran);
$stmt->execute();

header("Location: index.php?pesan=selesai");
exit;
?>