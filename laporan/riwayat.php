<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$no_rm = $_GET['no_rm'] ?? '';
$riwayat = [];

if ($no_rm) {
    $stmt = $koneksi->prepare("
        SELECT p.tanggal, d.nama AS dokter, pm.keluhan, pm.diagnosa, pm.tindakan
        FROM pendaftaran p
        JOIN dokter d ON p.id_dokter = d.id
        JOIN pemeriksaan pm ON p.id = pm.id_pendaftaran
        JOIN pasien ps ON p.id_pasien = ps.id
        WHERE ps.no_rm = ?
        ORDER BY p.tanggal DESC
    ");
    $stmt->bind_param("s", $no_rm);
    $stmt->execute();
    $riwayat = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-chart-bar me-2"></i>Laporan
            </a>
            <span class="text-white">Riwayat Pasien</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-history me-2"></i>Riwayat Rekam Medis Pasien</h3>

        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Nomor Rekam Medis (No. RM)</label>
                    <input type="text" name="no_rm" class="form-control" value="<?= htmlspecialchars($no_rm) ?>" placeholder="Contoh: RM00001" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Cari Riwayat</button>
                </div>
            </div>
        </form>

        <?php if ($no_rm): ?>
            <?php if (!empty($riwayat)): ?>
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5>Riwayat Kunjungan untuk No. RM: <?= htmlspecialchars($no_rm) ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Dokter</th>
                                        <th>Keluhan</th>
                                        <th>Diagnosa</th>
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($riwayat as $r): ?>
                                    <tr>
                                        <td><?= date('d-m-Y', strtotime($r['tanggal'])) ?></td>
                                        <td><?= htmlspecialchars($r['dokter']) ?></td>
                                        <td><?= htmlspecialchars($r['keluhan']) ?></td>
                                        <td><?= htmlspecialchars($r['diagnosa']) ?></td>
                                        <td><?= htmlspecialchars($r['tindakan']) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Tidak ada riwayat kunjungan untuk No. RM ini.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>