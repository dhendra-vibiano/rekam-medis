<?php
session_start();
require_once '../../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$id = (int)$_GET['id'];
if ($id == $_SESSION['user_id']) {
    $_SESSION['error'] = "Anda tidak bisa mengedit diri sendiri dari sini.";
    header("Location: index.php");
    exit;
}

// Ambil data user
$stmt = $koneksi->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User tidak ditemukan.");
}
$user = $result->fetch_assoc();

// Ambil role
$roles = $koneksi->query("SELECT * FROM roles");

$error = '';
if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $id_role = (int)$_POST['id_role'];

    if (empty($username) || empty($nama_lengkap)) {
        $error = "Username dan Nama Lengkap wajib diisi!";
    } else {
        // Cek username unik (kecuali diri sendiri)
        $stmt = $koneksi->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmt->bind_param("si", $username, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Username sudah digunakan oleh user lain!";
        } else {
            if (!empty($password)) {
                // Jika password diisi, hash baru
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $koneksi->prepare("UPDATE users SET username = ?, password = ?, nama_lengkap = ?, id_role = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $username, $password_hash, $nama_lengkap, $id_role, $id);
            } else {
                // Jika password kosong, jangan ubah password
                $stmt = $koneksi->prepare("UPDATE users SET username = ?, nama_lengkap = ?, id_role = ? WHERE id = ?");
                $stmt->bind_param("sssi", $username, $nama_lengkap, $id_role, $id);
            }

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
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../../dashboard.php">
                <i class="fas fa-notes-medical me-2"></i>Rekam Medis
            </a>
            <span class="text-white">Edit User</span>
        </div>
    </nav>

    <div class="container py-4">
        <h3><i class="fas fa-user-edit me-2"></i>Edit Pengguna</h3>
        <a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak ingin ganti password">
                <div class="form-text">Isi hanya jika ingin mengganti password.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="id_role" class="form-select" required>
                    <?php while ($role = $roles->fetch_assoc()): ?>
                        <option value="<?= $role['id'] ?>" <?= $user['id_role'] == $role['id'] ? 'selected' : '' ?>>
                            <?= ucfirst($role['nama_role']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-warning">Update User</button>
        </form>
    </div>
</body>
</html>