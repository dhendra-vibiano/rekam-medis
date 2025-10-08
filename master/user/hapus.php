<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = (int)$_GET['id'];

// Cegah hapus diri sendiri
if ($id == $_SESSION['user_id']) {
    $_SESSION['error'] = "Anda tidak bisa menghapus akun Anda sendiri.";
    header("Location: index.php");
    exit;
}

// Cegah hapus user terakhir dengan role admin
$stmt = $koneksi->prepare("SELECT COUNT(*) as total FROM users WHERE id_role = 1");
$stmt->execute();
$admin_count = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $koneksi->prepare("SELECT id_role FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user_role = $stmt->get_result()->fetch_assoc()['id_role'];

if ($user_role == 1 && $admin_count <= 1) {
    $_SESSION['error'] = "Tidak bisa menghapus satu-satunya admin.";
    header("Location: index.php");
    exit;
}

// Hapus user
$stmt = $koneksi->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php?pesan=hapus");
exit;
?>