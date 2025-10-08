<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$error = '';
if ($_POST) {
    $nama = trim($_POST['nama']);
    $spesialisasi = trim($_POST['spesialisasi']);
    $no_telepon = trim($_POST['no_telepon']);

    if (empty($nama)) {
        $error = "Nama dokter wajib diisi!";
    } else {
        $stmt = $koneksi->prepare("INSERT INTO dokter (nama, spesialisasi, no_telepon) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $spesialisasi, $no_telepon);

        if ($stmt->execute()) {
            header("Location: index.php?pesan=tambah");
            exit;
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Tambah Dokter</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-user-md me-2"></i>Tambah Dokter Baru</h3>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Dokter <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spesialisasi</label>
                <input type="text" name="spesialisasi" class="form-control" value="<?= htmlspecialchars($_POST['spesialisasi'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="<?= htmlspecialchars($_POST['no_telepon'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-success">Simpan Dokter</button>
        </form>
    </div>
</body>
</html>