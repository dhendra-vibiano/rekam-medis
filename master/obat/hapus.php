<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = (int)$_GET['id'];

// Cek apakah obat sedang digunakan di resep (nanti kita buat tabel resep)
// Untuk sekarang, langsung hapus karena belum ada tabel resep
$stmt = $koneksi->prepare("DELETE FROM obat WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?pesan=hapus");
} else {
    $_SESSION['error'] = "Gagal menghapus obat.";
    header("Location: index.php");
}
exit;
?>