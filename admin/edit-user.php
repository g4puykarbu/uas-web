<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: ../index.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT u.id, u.username, u.role, p.nama_lengkap, p.alamat, k.email, k.no_hp
    FROM users u
    LEFT JOIN profil p ON u.id = p.user_id
    LEFT JOIN kontak k ON u.id = k.user_id
    WHERE u.id = ?
");
$stmt->execute([$id]);
$data = $stmt->fetch();

if (!$data) {
    header("Location: ../index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username     = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email        = trim($_POST['email']);
    $no_hp        = trim($_POST['no_hp']);
    $alamat       = trim($_POST['alamat']);

    try {
        $pdo->beginTransaction();

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt1 = $pdo->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
            $stmt1->execute([$username, $password, $id]);
        } else {
            $stmt1 = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
            $stmt1->execute([$username, $id]);
        }

        $cekProfil = $pdo->prepare("SELECT id FROM profil WHERE user_id = ?");
        $cekProfil->execute([$id]);
        if ($cekProfil->fetch()) {
            $stmt2 = $pdo->prepare("UPDATE profil SET nama_lengkap = ?, alamat = ? WHERE user_id = ?");
            $stmt2->execute([$nama_lengkap, $alamat, $id]);
        } else {
            $stmt2 = $pdo->prepare("INSERT INTO profil (user_id, nama_lengkap, alamat) VALUES (?, ?, ?)");
            $stmt2->execute([$id, $nama_lengkap, $alamat]);
        }

        $cekKontak = $pdo->prepare("SELECT id FROM kontak WHERE user_id = ?");
        $cekKontak->execute([$id]);
        if ($cekKontak->fetch()) {
            $stmt3 = $pdo->prepare("UPDATE kontak SET email = ?, no_hp = ? WHERE user_id = ?");
            $stmt3->execute([$email, $no_hp, $id]);
        } else {
            $stmt3 = $pdo->prepare("INSERT INTO kontak (user_id, email, no_hp) VALUES (?, ?, ?)");
            $stmt3->execute([$id, $email, $no_hp]);
        }

        $pdo->commit();
        header("Location: ../index.php?msg=Data user berhasil diupdate");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Gagal update: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="bg-light py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white"><h5 class="mb-0">Edit User</h5></div>
                <div class="card-body">
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak diganti)</small></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2" required><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="../index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>