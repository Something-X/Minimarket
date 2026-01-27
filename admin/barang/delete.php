<?php
/**
 * Kelola Barang - Hapus
 * Proses untuk menghapus barang
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

// Hanya terima POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$kode = $_POST['kode_barang'] ?? '';

if (empty($kode)) {
    $_SESSION['error'] = 'Kode barang tidak valid!';
    header('Location: index.php');
    exit;
}

$pdo = getConnection();

try {
    // Cek apakah barang pernah digunakan dalam transaksi
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM detail_transaksi WHERE kode_barang = ?");
    $stmt->execute([$kode]);
    $usedInTransaction = $stmt->fetchColumn() > 0;

    if ($usedInTransaction) {
        $_SESSION['error'] = 'Barang tidak dapat dihapus karena sudah pernah digunakan dalam transaksi!';
    } else {
        // Hapus barang
        $stmt = $pdo->prepare("DELETE FROM barang WHERE kode_barang = ?");
        $stmt->execute([$kode]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['success'] = 'Barang berhasil dihapus!';
        } else {
            $_SESSION['error'] = 'Barang tidak ditemukan!';
        }
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Gagal menghapus barang: ' . $e->getMessage();
}

header('Location: index.php');
exit;
