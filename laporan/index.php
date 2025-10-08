<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekam Medis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Laporan</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-chart-bar me-2"></i>Menu Laporan</h3>
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <a href="harian.php" class="text-decoration-none">
                    <div class="card text-center p-3 h-100">
                        <i class="fas fa-calendar-day fa-2x mb-2 text-primary"></i>
                        <h5>Laporan Harian</h5>
                        <p class="text-muted small">Daftar pasien per tanggal</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="riwayat.php" class="text-decoration-none">
                    <div class="card text-center p-3 h-100">
                        <i class="fas fa-history fa-2x mb-2 text-success"></i>
                        <h5>Riwayat Pasien</h5>
                        <p class="text-muted small">Rekam medis lengkap pasien</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="harian.php?cetak=resep" class="text-decoration-none">
                    <div class="card text-center p-3 h-100">
                        <i class="fas fa-prescription fa-2x mb-2 text-info"></i>
                        <h5>Cetak Resep</h5>
                        <p class="text-muted small">Cetak resep pasien hari ini</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</body>
</html>