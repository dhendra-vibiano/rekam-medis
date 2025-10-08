<?php
session_start();
require_once '../config.php';

// Hanya admin & petugas yang boleh akses
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'petugas'])) {
    header("Location: ../login.php");
    exit;
}

$tanggal = date('Y-m-d');
$stmt = $koneksi->prepare("
    SELECT p.id, p.no_antrian, ps.nama AS nama_pasien, ps.no_rm, 
           d.nama AS nama_dokter, p.status
    FROM pendaftaran p
    JOIN pasien ps ON p.id_pasien = ps.id
    JOIN dokter d ON p.id_dokter = d.id
    WHERE p.tanggal = ?
    ORDER BY p.no_antrian
");
$stmt->bind_param("s", $tanggal);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Hari Ini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Pendaftaran Pasien</span>
        </div>
    </nav>

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-calendar-check me-2"></i>Pendaftaran Hari Ini (<?= date('d-m-Y') ?>)</h3>
            <a href="tambah.php" class="btn btn-success"><i class="fas fa-user-plus me-1"></i> Daftar Pasien Baru</a>
        </div>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'berhasil'): ?>
            <div class="alert alert-success">Pendaftaran berhasil! Nomor antrian telah diberikan.</div>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Antrian</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= $row['no_antrian'] ?></strong></td>
                            <td><?= htmlspecialchars($row['no_rm']) ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                            <td>
                                <?php if ($row['status'] == 'menunggu'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($row['status'] == 'diperiksa'): ?>
                                    <span class="badge bg-info">Diperiksa</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">Belum ada pasien yang mendaftar hari ini.</div>
        <?php endif; ?>
    </div>
</body>
</html>