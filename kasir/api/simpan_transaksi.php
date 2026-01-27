<?php
/**
 * API Simpan Transaksi
 * Endpoint untuk menyimpan transaksi dan mengurangi stok
 * Request: POST JSON dengan array items
 * Response: JSON dengan id_transaksi atau error
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

// Cek login
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ambil data JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['items']) || empty($input['items'])) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong']);
    exit;
}

$items = $input['items'];
$pdo = getConnection();

try {
    // Mulai transaction
    $pdo->beginTransaction();

    // Hitung total
    $totalHarga = 0;
    foreach ($items as $item) {
        $totalHarga += $item['harga'] * $item['qty'];
    }

    // Insert ke tabel transaksi
    $stmt = $pdo->prepare("INSERT INTO transaksi (id_user, total_harga) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $totalHarga]);
    $idTransaksi = $pdo->lastInsertId();

    // Insert detail dan kurangi stok
    $stmtDetail = $pdo->prepare("INSERT INTO detail_transaksi (id_transaksi, kode_barang, harga_saat_transaksi, qty, subtotal) VALUES (?, ?, ?, ?, ?)");
    $stmtUpdateStok = $pdo->prepare("UPDATE barang SET stok = stok - ? WHERE kode_barang = ? AND stok >= ?");

    foreach ($items as $item) {
        $subtotal = $item['harga'] * $item['qty'];

        // Insert detail
        $stmtDetail->execute([
            $idTransaksi,
            $item['kode_barang'],
            $item['harga'],
            $item['qty'],
            $subtotal
        ]);

        // Update stok
        $stmtUpdateStok->execute([
            $item['qty'],
            $item['kode_barang'],
            $item['qty']
        ]);

        // Cek apakah stok berhasil dikurangi
        if ($stmtUpdateStok->rowCount() === 0) {
            throw new Exception("Stok barang {$item['kode_barang']} tidak mencukupi");
        }
    }

    // Commit transaction
    $pdo->commit();

    echo json_encode([
        'success' => true,
        'id_transaksi' => $idTransaksi,
        'total_harga' => $totalHarga
    ]);

} catch (Exception $e) {
    // Rollback jika gagal
    $pdo->rollBack();

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
