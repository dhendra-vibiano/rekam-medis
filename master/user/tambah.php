<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

// Ambil daftar role
$roles = $koneksi->query("SELECT * FROM roles");

$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $id_role = (int)$_POST['id_role'];

    if (empty($username) || empty($password) || empty($nama_lengkap)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        // Cek username unik
        $stmt = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $koneksi->prepare("INSERT INTO users (username, password, nama_lengkap, id_role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sssi", $username, $password_hash, $nama_lengkap, $id_role);

            if ($stmt->execute()) {
                header("Location: index.php?pesan=tambah");
                exit;
            } else {
                $error = "Gagal menyimpan data.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Tambah User</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-user-plus me-2"></i>Tambah Pengguna Baru</h3>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                <div class="form-text">Gunakan kombinasi huruf dan angka. Minimal 4 karakter.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control" required>
                <div class="form-text">Minimal 6 karakter.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="id_role" class="form-select" required>
                    <option value="">-- Pilih Role --</option>
                    <?php while ($role = $roles->fetch_assoc()): ?>
                        <option value="<?= $role['id'] ?>" <?= (($_POST['id_role'] ?? '') == $role['id']) ? 'selected' : '' ?>>
                            <?= ucfirst($role['nama_role']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan User</button>
        </form>
    </div>
</body>
</html>