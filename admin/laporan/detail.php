<?php
/**
 * Detail Transaksi (AJAX)
 * Mengembalikan HTML detail transaksi untuk modal
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

$id = $_GET['id'] ?? '';

if (empty($id)) {
    echo '<p class="text-danger">ID transaksi tidak valid!</p>';
    exit;
}

$pdo = getConnection();

// Ambil detail transaksi
$stmt = $pdo->prepare("
    SELECT dt.*, b.nama_barang 
    FROM detail_transaksi dt 
    JOIN barang b ON dt.kode_barang = b.kode_barang 
    WHERE dt.id_transaksi = ?
");
$stmt->execute([$id]);
$details = $stmt->fetchAll();

if (empty($details)) {
    echo '<p class="text-muted">Tidak ada detail transaksi</p>';
    exit;
}

// Hitung total
$total = array_sum(array_column($details, 'subtotal'));
?>

<div class="table-responsive">
    <table class="table table-sm">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th class="text-end">Harga</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $d): ?>
                <tr>
                    <td><code><?= htmlspecialchars($d['kode_barang']) ?></code></td>
                    <td>
                        <?= htmlspecialchars($d['nama_barang']) ?>
                    </td>
                    <td class="text-end">Rp
                        <?= number_format($d['harga_saat_transaksi'], 0, ',', '.') ?>
                    </td>
                    <td class="text-center">
                        <?= $d['qty'] ?>
                    </td>
                    <td class="text-end">Rp
                        <?= number_format($d['subtotal'], 0, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="4" class="text-end">Total:</td>
                <td class="text-end">Rp
                    <?= number_format($total, 0, ',', '.') ?>
                </td>
            </tr>
        </tfoot>
    </table>
</div>