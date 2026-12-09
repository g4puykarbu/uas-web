<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'] ?? null;
if ($id) {
    $pdo->beginTransaction();
    try {
        $stmtKontak = $pdo->prepare("DELETE FROM kontak WHERE user_id = ?");
        $stmtKontak->execute([$id]);

        $stmtProfil = $pdo->prepare("DELETE FROM profil WHERE user_id = ?");
        $stmtProfil->execute([$id]);

        $stmtUser = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmtUser->execute([$id]);

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
    }
}

header("Location: ../index.php?msg=User berhasil dihapus");
exit;