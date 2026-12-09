<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role   = $_SESSION['role'];
$userId = $_SESSION['user_id'];

//Ambil data profil & kontak user yang lagi login
$stmtMe = $pdo->prepare("
    SELECT u.username, u.role, p.nama_lengkap, p.alamat, k.email, k.no_hp
    FROM users u
    LEFT JOIN profil p ON u.id = p.user_id
    LEFT JOIN kontak k ON u.id = k.user_id
    WHERE u.id = ?
");
$stmtMe->execute([$userId]);
$me = $stmtMe->fetch();

//Kalo  role admin, ambil semua data user untuk tabel CRUD
$usersList = [];
if ($role === 'admin') {
    $stmtAll = $pdo->query("
        SELECT u.id, u.username, u.role, p.nama_lengkap, p.alamat, k.email, k.no_hp
        FROM users u
        LEFT JOIN profil p ON u.id = p.user_id
        LEFT JOIN kontak k ON u.id = k.user_id
        ORDER BY u.id ASC
    ");
    $usersList = $stmtAll->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Dashboard</span>
        <div class="d-flex align-items-center text-white">
            <span class="me-3"><?= htmlspecialchars($me['nama_lengkap'] ?? $_SESSION['username']) ?></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <!-- BAGIAN UMUM (TAMPIL UNTUK USER & ADMIN) -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <h3 class="mb-1">Selamat Datang, <?= htmlspecialchars($me['nama_lengkap'] ?? $_SESSION['username']) ?>!</h3>
            <p class="text-muted mb-0">Anda login sebagai <strong><?= htmlspecialchars($role) ?></strong>.</p>
        </div>
    </div>

    <!-- BAGIAN KHUSUS ADMIN -->
    <?php if ($role === 'admin'): ?>
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">Kelola Data User</h5>
                <a href="admin/tambah-user.php" class="btn btn-primary btn-sm">+ Tambah User</a>
            </div>
            <div class="card-body">
                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usersList as $i => $u): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td>
                                    <span class="badge <?= $u['role'] === 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($u['nama_lengkap'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($u['no_hp'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($u['alamat'] ?? '-') ?></td>
                                <td>
                                    <a href="admin/edit-user.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <?php if ($u['role'] !== 'admin' && $u['id'] != $_SESSION['user_id']): ?>
                                        <a href="admin/hapus-user.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus user ini?')">Hapus</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</body>
</html>