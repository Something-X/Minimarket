<?php
/**
 * Kelola User - Hapus
 * Proses untuk menghapus user
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

// Hanya terima POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = $_POST['id'] ?? '';

if (empty($id)) {
    $_SESSION['error'] = 'ID user tidak valid!';
    header('Location: index.php');
    exit;
}

// Tidak boleh menghapus diri sendiri
if ($id == $_SESSION['user_id']) {
    $_SESSION['error'] = 'Anda tidak dapat menghapus akun Anda sendiri!';
    header('Location: index.php');
    exit;
}

$pdo = getConnection();

try {
    // Cek apakah user pernah melakukan transaksi
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM transaksi WHERE id_user = ?");
    $stmt->execute([$id]);
    $hasTransactions = $stmt->fetchColumn() > 0;

    if ($hasTransactions) {
        $_SESSION['error'] = 'User tidak dapat dihapus karena sudah pernah melakukan transaksi!';
    } else {
        // Hapus user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = 'User berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'User tidak ditemukan!';
        }
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Gagal menghapus user: ' . $e->getMessage();
}

header('Location: index.php');
exit;
