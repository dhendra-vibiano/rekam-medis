<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'dokter'])) {
    header("Location: ../login.php");
    exit;
}

$id_pendaftaran = (int)$_GET['id'];

// Ambil data pendaftaran + pasien + dokter
$stmt = $koneksi->prepare("
    SELECT p.*, ps.nama AS nama_pasien, ps.no_rm, ps.jenis_kelamin, ps.tanggal_lahir,
           d.nama AS nama_dokter
    FROM pendaftaran p
    JOIN pasien ps ON p.id_pasien = ps.id
    JOIN dokter d ON p.id_dokter = d.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $id_pendaftaran);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Pendaftaran tidak ditemukan.");
}
$pendaftaran = $result->fetch_assoc();

// Cek apakah dokter yang login adalah dokter yang bertugas
if ($_SESSION['role'] == 'dokter') {
    // Ambil nama dokter dari session (bisa dari username atau perlu join ke tabel dokter)
    // Untuk sederhananya, kita asumsikan username dokter = nama dokter (seperti di master)
    if ($_SESSION['username'] != $pendaftaran['nama_dokter']) {
        $_SESSION['error'] = "Anda tidak berhak mengakses rekam medis pasien ini.";
        header("Location: index.php");
        exit;
    }
}

$error = '';
$success = false;

if ($_POST) {
    $keluhan = trim($_POST['keluhan']);
    $diagnosa = trim($_POST['diagnosa']);
    $tindakan = trim($_POST['tindakan']);
    $catatan_dokter = trim($_POST['catatan_dokter']);

    // Simpan ke tabel pemeriksaan
    $stmt = $koneksi->prepare("
        INSERT INTO pemeriksaan (id_pendaftaran, keluhan, diagnosa, tindakan, catatan_dokter) 
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("issss", $id_pendaftaran, $keluhan, $diagnosa, $tindakan, $catatan_dokter);

    if ($stmt->execute()) {
        // Update status pendaftaran menjadi "diperiksa"
        $stmt = $koneksi->prepare("UPDATE pendaftaran SET status = 'diperiksa' WHERE id = ?");
        $stmt->bind_param("i", $id_pendaftaran);
        $stmt->execute();

        $success = true;
    } else {
        $error = "Gagal menyimpan rekam medis.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekam Medis - <?= htmlspecialchars($pendaftaran['nama_pasien']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Rekam Medis Pasien</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-file-medical me-2"></i>Rekam Medis Pasien</h3>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <h4><i class="fas fa-check-circle"></i> Rekam medis berhasil disimpan!</h4>
                <p>Status pendaftaran telah diupdate menjadi <strong>"Diperiksa"</strong>.</p>
                <a href="selesai.php?id=<?= $pendaftaran['id'] ?>" class="btn btn-success">
                    <i class="fas fa-check me-1"></i> Tandai Selesai
                </a>
            </div>
            <?php return; ?>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5>Data Pasien</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>No. RM:</strong> <?= htmlspecialchars($pendaftaran['no_rm']) ?></p>
                        <p><strong>Nama:</strong> <?= htmlspecialchars($pendaftaran['nama_pasien']) ?></p>
                        <p><strong>Jenis Kelamin:</strong> <?= $pendaftaran['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Tanggal Lahir:</strong> <?= $pendaftaran['tanggal_lahir'] ?: '-' ?></p>
                        <p><strong>Dokter:</strong> <?= htmlspecialchars($pendaftaran['nama_dokter']) ?></p>
                        <p><strong>No. Antrian:</strong> <?= $pendaftaran['no_antrian'] ?></p>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Keluhan Pasien</label>
                <textarea name="keluhan" class="form-control" rows="4" required><?= htmlspecialchars($_POST['keluhan'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Diagnosa</label>
                <textarea name="diagnosa" class="form-control" rows="4" required><?= htmlspecialchars($_POST['diagnosa'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Tindakan</label>
                <textarea name="tindakan" class="form-control" rows="4" required><?= htmlspecialchars($_POST['tindakan'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Catatan Dokter (Opsional)</label>
                <textarea name="catatan_dokter" class="form-control" rows="3"><?= htmlspecialchars($_POST['catatan_dokter'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Rekam Medis</button>
        </form>
    </div>
</body>
</html>