<?php
session_start();
require_once '../includes/config.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

// Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];
    
    // Jangan biarkan admin menghapus dirinya sendiri
    if ($admin_id == $_SESSION['admin_id']) {
        $_SESSION['error'] = "Anda tidak dapat menghapus akun sendiri!";
        header('Location: add-admin.php');
        exit();
    }
    
    // Delete admin
    $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
    if ($stmt->execute([$admin_id])) {
        $_SESSION['success'] = "Admin berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus admin!";
    }
}

header('Location: add-admin.php');
exit();
?>