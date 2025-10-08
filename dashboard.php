<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Rekam Medis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis Klinik
            </a>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" id="userMenu"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['username']) ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                    <li><span class="dropdown-item-text text-muted"><?= ucfirst($_SESSION['role']) ?></span></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h3>Selamat Datang di Dashboard</h3>
        <div class="row mt-4">
            <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas'): ?>
            <div class="col-md-4 mb-3">
                <a href="pasien/" class="text-decoration-none">
                    <div class="card text-center p-3 bg-light">
                        <i class="fas fa-user-injured fa-2x mb-2"></i>
                        <h5>Data Pasien</h5>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="pendaftaran/" class="text-decoration-none">
                    <div class="card text-center p-3 bg-light">
                        <i class="fas fa-calendar-check fa-2x mb-2"></i>
                        <h5>Pendaftaran</h5>
                    </div>
                </a>
            </div>
            <?php endif; ?>

            <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'dokter'): ?>
            <div class="col-md-4 mb-3">
                <a href="pemeriksaan/" class="text-decoration-none">
                    <div class="card text-center p-3 bg-light">
                        <i class="fas fa-stethoscope fa-2x mb-2"></i>
                        <h5>Pemeriksaan</h5>
                    </div>
                </a>
            </div>
            <?php endif; ?>

            <?php if ($_SESSION['role'] == 'admin'): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-cogs me-2"></i>Master Data
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="master/dokter/" class="btn btn-outline-primary">
                                <i class="fas fa-user-md me-1"></i> Dokter
                            </a>
                            <a href="master/obat/" class="btn btn-outline-success">
                                <i class="fas fa-pills me-1"></i> Obat
                            </a>
                            <a href="master/user/" class="btn btn-outline-info">
                                <i class="fas fa-users me-1"></i> User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <div class="col-md-4 mb-3">
                <a href="laporan/" class="text-decoration-none">
                    <div class="card text-center p-3 bg-light h-100">
                        <i class="fas fa-chart-bar fa-2x mb-2 text-primary"></i>
                        <h5>Laporan</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>