<?php
/**
 * API Cari Barang
 * Endpoint untuk mencari barang berdasarkan kode atau nama
 * Response: JSON array of barang
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';

// Cek login
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$query = trim($_GET['q'] ?? '');

if (strlen($query) < 2) {
    echo json_encode([]);
    exit;
}

$pdo = getConnection();

try {
    // Cari barang berdasarkan kode atau nama (stok > 0)
    $stmt = $pdo->prepare("
        SELECT kode_barang, nama_barang, harga, stok 
        FROM barang 
        WHERE (kode_barang LIKE ? OR nama_barang LIKE ?) AND stok > 0
        ORDER BY nama_barang ASC
        LIMIT 10
    ");

    $searchTerm = '%' . $query . '%';
    $stmt->execute([$searchTerm, $searchTerm]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($results);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
