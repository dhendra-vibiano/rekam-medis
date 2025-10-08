<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $koneksi->prepare("SELECT * FROM obat WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Obat tidak ditemukan.");
}
$obat = $result->fetch_assoc();

$error = '';
if ($_POST) {
    $nama_obat = trim($_POST['nama_obat']);
    $kategori = trim($_POST['kategori']);
    $stok = (int)$_POST['stok'];
    $harga = (float)$_POST['harga'];

    if (empty($nama_obat)) {
        $error = "Nama obat wajib diisi!";
    } else {
        // Cek duplikat (kecuali diri sendiri)
        $stmt = $koneksi->prepare("SELECT id FROM obat WHERE LOWER(nama_obat) = LOWER(?) AND id != ?");
        $stmt->bind_param("si", $nama_obat, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Obat dengan nama tersebut sudah ada!";
        } else {
            $stmt = $koneksi->prepare("UPDATE obat SET nama_obat = ?, kategori = ?, stok = ?, harga = ? WHERE id = ?");
            $stmt->bind_param("ssid", $nama_obat, $kategori, $stok, $harga, $id);

            if ($stmt->execute()) {
                header("Location: index.php?pesan=edit");
                exit;
            } else {
                $error = "Gagal mengupdate data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Obat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Edit Obat</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-pills me-2"></i>Edit Obat</h3>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                <input type="text" name="nama_obat" class="form-control" value="<?= htmlspecialchars($obat['nama_obat']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($obat['kategori']) ?>">
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $obat['stok'] ?>" min="0">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?= $obat['harga'] ?>" min="0" step="100">
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">Update Obat</button>
        </form>
    </div>
</body>
</html>