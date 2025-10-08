<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'petugas'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil daftar dokter
$dokter_list = $koneksi->query("SELECT * FROM dokter ORDER BY nama");

$error = '';
$success = false;
$no_antrian = 0;

if ($_POST) {
    $nama = trim($_POST['nama'] ?? '');
    $tempat_lahir = trim($_POST['tempat_lahir'] ?? '');
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat = trim($_POST['alamat'] ?? '');
    $no_telepon = trim($_POST['no_telepon'] ?? '');
    $id_dokter = (int)($_POST['id_dokter'] ?? 0);
    $no_rm_input = trim($_POST['no_rm'] ?? '');
    $jenis_pasien = $_POST['jenis_pasien'] ?? '';
    $tanggal_sekarang = date('Y-m-d');

    $error = '';
    $pasien_id = null;

    // === 1. VALIDASI ===
    if ($jenis_pasien === 'lama') {
        if (empty($no_rm_input)) {
            $error = "Nomor RM wajib diisi!";
        } elseif ($id_dokter <= 0) {
            $error = "Pilih dokter yang valid!";
        }
    } else { // pasien baru
        if (empty($nama) || empty($jenis_kelamin) || empty($id_dokter)) {
            $error = "Nama, jenis kelamin, dan dokter wajib diisi!";
        } elseif (!in_array($jenis_kelamin, ['L', 'P'])) {
            $error = "Jenis kelamin tidak valid!";
        } elseif ($id_dokter <= 0) {
            $error = "Pilih dokter yang valid!";
        }
    }

    // === 2. JIKA TIDAK ADA ERROR, CARI/BUAT PASIEN ===
    if (!$error) {
        if ($jenis_pasien === 'lama') {
            // Cari pasien berdasarkan No. RM
            $stmt = $koneksi->prepare("SELECT id FROM pasien WHERE no_rm = ?");
            $stmt->bind_param("s", $no_rm_input);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res->num_rows == 0) {
                $error = "Nomor RM tidak ditemukan!";
            } else {
                $pasien_id = $res->fetch_assoc()['id'];
            }
        } else {
            // Pasien baru: buat data pasien
            $no_rm = generateNoRM($koneksi);
            $stmt = $koneksi->prepare("INSERT INTO pasien (no_rm, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, no_telepon) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $no_rm, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $no_telepon);
            if (!$stmt->execute()) {
                $error = "Gagal menyimpan data pasien.";
            } else {
                $pasien_id = $stmt->insert_id;
            }
        }
    }

    // === 3. JIKA MASIH TIDAK ADA ERROR, SIMPAN PENDAFTARAN ===
    if (!$error && $pasien_id) {
        // Cek apakah pasien sudah daftar hari ini
        $stmt = $koneksi->prepare("SELECT id FROM pendaftaran WHERE id_pasien = ? AND tanggal = ?");
        $stmt->bind_param("is", $pasien_id, $tanggal_sekarang);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Pasien ini sudah mendaftar hari ini!";
        } else {
            // Generate no antrian
            $no_antrian = generateNoAntrian($koneksi, $tanggal_sekarang);

            // Simpan pendaftaran
            $stmt = $koneksi->prepare("INSERT INTO pendaftaran (id_pasien, id_dokter, tanggal, no_antrian, status) 
                                      VALUES (?, ?, ?, ?, 'menunggu')");
            $stmt->bind_param("iiss", $pasien_id, $id_dokter, $tanggal_sekarang, $no_antrian);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Gagal menyimpan pendaftaran.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Pasien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .form-section {
            border-left: 3px solid #0d6efd;
            padding-left: 15px;
            margin-bottom: 20px;
        }
    </style>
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
        <h3><i class="fas fa-user-plus me-2"></i>Form Pendaftaran Pasien</h3>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali ke Daftar</a>

        <?php if ($success): ?>
        <div class="alert alert-success">
            <h4><i class="fas fa-check-circle"></i> Pendaftaran Berhasil!</h4>
            <p>Pasien <strong><?= htmlspecialchars($_POST['nama']) ?></strong> telah terdaftar.</p>
            <p><strong>Nomor Antrian:</strong> <?= $no_antrian ?></p>
            <a href="tambah.php" class="btn btn-primary">Daftar Pasien Lain</a>
        </div>
        <?php return; ?>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <!-- Pilihan: Pasien Lama atau Baru -->
            <div class="form-section">
                <h5><i class="fas fa-id-card me-2"></i>Data Pasien</h5>
                <div class="mb-3">
                    <label class="form-label">Apakah pasien sudah pernah berobat di sini?</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_pasien" id="lama" value="lama"
                            onchange="togglePasienForm('lama')" <?= !empty($_POST['no_rm']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="lama">Ya, pasien lama (masukkan No. RM)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_pasien" id="baru" value="baru"
                            onchange="togglePasienForm('baru')"
                            <?= (empty($_POST) || !empty($_POST['nama'])) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="baru">Belum pernah (isi data lengkap)</label>
                    </div>
                </div>

                <!-- Input No. RM untuk pasien lama -->
                <div id="form-lama" class="mb-3" style="<?= (!empty($_POST['no_rm']) ? '' : 'display:none;') ?>">
                    <label class="form-label">Nomor Rekam Medis (No. RM) <span class="text-danger">*</span></label>
                    <input type="text" name="no_rm" class="form-control"
                        value="<?= htmlspecialchars($_POST['no_rm'] ?? '') ?>" placeholder="Contoh: RM00001">
                </div>

                <!-- Form pasien baru -->
                <div id="form-baru" style="<?= (!empty($_POST['no_rm']) ? 'display:none;' : '') ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control"
                                    value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L" <?= ($_POST['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' ?>>
                                        Laki-laki</option>
                                    <option value="P" <?= ($_POST['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' ?>>
                                        Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control"
                                    value="<?= htmlspecialchars($_POST['tempat_lahir'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control"
                                    value="<?= $_POST['tanggal_lahir'] ?? '' ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control"
                            rows="2"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control"
                            value="<?= htmlspecialchars($_POST['no_telepon'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Pilih Dokter -->
            <div class="form-section">
                <h5><i class="fas fa-user-md me-2"></i>Pilih Dokter</h5>
                <div class="mb-3">
                    <select name="id_dokter" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php while ($d = $dokter_list->fetch_assoc()): ?>
                        <option value="<?= $d['id'] ?>"
                            <?= ($_POST['id_dokter'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['nama']) ?> (<?= htmlspecialchars($d['spesialisasi'] ?: 'Umum') ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-success">Daftarkan Pasien</button>
        </form>
    </div>

    <script>
        function togglePasienForm(jenis) {
            const formLama = document.getElementById('form-lama');
            const formBaru = document.getElementById('form-baru');
            const fieldsBaru = formBaru.querySelectorAll('input, select');

            if (jenis === 'lama') {
                formLama.style.display = 'block';
                formBaru.style.display = 'none';

                // Disable semua field di form baru
                fieldsBaru.forEach(field => {
                    field.disabled = true;
                    field.removeAttribute('required'); // Hilangkan required agar tidak di-validasi
                });
            } else {
                formLama.style.display = 'none';
                formBaru.style.display = 'block';

                // Enable & tambahkan required kembali
                fieldsBaru.forEach(field => {
                    field.disabled = false;
                    if (field.name !== 'no_rm') { // no_rm tidak ada di form baru
                        field.setAttribute('required', 'required');
                    }
                });
            }
        }

        // Inisialisasi saat load
        document.addEventListener('DOMContentLoaded', function () {
            const radioLama = document.getElementById('lama');
            const radioBaru = document.getElementById('baru');

            if (radioLama.checked) {
                togglePasienForm('lama');
            } else {
                togglePasienForm('baru');
            }
        });
    </script>
</body>

</html>