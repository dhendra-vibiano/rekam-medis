<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

// Default tanggal hari ini
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$cetak = $_GET['cetak'] ?? '';

// Ambil data pendaftaran hari ini
$stmt = $koneksi->prepare("
    SELECT p.id, p.no_antrian, p.tanggal, ps.no_rm, ps.nama AS nama_pasien, 
           d.nama AS nama_dokter, p.status,
           pm.keluhan, pm.diagnosa
    FROM pendaftaran p
    JOIN pasien ps ON p.id_pasien = ps.id
    JOIN dokter d ON p.id_dokter = d.id
    LEFT JOIN pemeriksaan pm ON p.id = pm.id_pendaftaran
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
    <title>Laporan Harian - <?= date('d-m-Y', strtotime($tanggal)) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php if ($cetak === 'resep'): ?>
    <style>
        @media print {
            .no-print { display: none; }
            body { font-size: 12px; }
            table { font-size: 12px; }
        }
    </style>
    <?php endif; ?>
</head>
<body>
    <?php if ($cetak !== 'resep'): ?>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-chart-bar me-2"></i>Laporan
            </a>
            <span class="text-white">Laporan Harian</span>
        </div>
    </nav>
    <?php endif; ?>

    <div class="container py-4">
        <?php if ($cetak !== 'resep'): ?>
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h3><i class="fas fa-calendar-day me-2"></i>Laporan Harian Pasien</h3>
            <button onclick="window.print()" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i> Cetak
            </button>
        </div>

        <form method="GET" class="mb-4 no-print">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Pilih Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" max="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
            </div>
        </form>
        <?php endif; ?>

        <div class="text-center mb-3">
            <h4 class="mb-1">KLINIK SEHAT SELALU</h4>
            <p class="mb-0">Jl. Sehat No. 123, Kota Sehat</p>
            <p class="mb-2">Laporan Pasien Tanggal: <strong><?= date('d-m-Y', strtotime($tanggal)) ?></strong></p>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered <?= $cetak === 'resep' ? 'table-sm' : '' ?>">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>No. Antrian</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <?php if ($cetak !== 'resep'): ?>
                            <th>Status</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['no_antrian'] ?></td>
                            <td><?= htmlspecialchars($row['no_rm']) ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars($row['nama_dokter']) ?></td>
                            <?php if ($cetak !== 'resep'): ?>
                            <td>
                                <?php if ($row['status'] == 'menunggu'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($row['status'] == 'diperiksa'): ?>
                                    <span class="badge bg-info">Diperiksa</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['keluhan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['diagnosa'] ?? '-') ?></td>
                            <?php endif; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($cetak !== 'resep'): ?>
            <div class="text-end mt-4 no-print">
                <a href="?tanggal=<?= $tanggal ?>&cetak=resep" target="_blank" class="btn btn-info">
                    <i class="fas fa-prescription me-1"></i> Cetak Resep Hari Ini
                </a>
            </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">Tidak ada data pasien pada tanggal ini.</div>
        <?php endif; ?>
    </div>

    <?php if ($cetak !== 'resep'): ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php endif; ?>
</body>
</html>