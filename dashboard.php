<?php
/**
 * Dashboard
 * Halaman utama setelah login
 * Menampilkan ringkasan statistik untuk admin
 */
$pageTitle = 'Dashboard';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';

$pdo = getConnection();

// Statistik untuk admin
$dbError = false;
if (isAdmin()) {
    try {
        // Total barang
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM barang");
        $totalBarang = $stmt->fetch()['total'];

        // Total user
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
        $totalUser = $stmt->fetch()['total'];

        // Transaksi hari ini
        $stmt = $pdo->query("SELECT COUNT(*) as total, COALESCE(SUM(total_harga), 0) as pendapatan 
                             FROM transaksi 
                             WHERE DATE(tanggal_transaksi) = CURDATE()");
        $transaksiHariIni = $stmt->fetch();

        // Total stok barang
        $stmt = $pdo->query("SELECT COALESCE(SUM(stok), 0) as total FROM barang");
        $totalStok = $stmt->fetch()['total'];
    } catch (PDOException $e) {
        $dbError = true;
        $totalBarang = 0;
        $totalUser = 0;
        $transaksiHariIni = ['total' => 0, 'pendapatan' => 0];
        $totalStok = 0;
    }
}
?>

<div class="row g-4">
    <?php if (isAdmin()): ?>
        <?php if ($dbError): ?>
            <!-- Database Warning -->
            <div class="col-12">
                <div class="alert alert-warning d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                    <div>
                        <strong>Database belum lengkap!</strong><br>
                        Silakan jalankan file <code>schema.sql</code> di phpMyAdmin untuk membuat tabel yang diperlukan.
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- Card Total Barang -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-box-seam text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0">
                                <?= number_format($totalBarang) ?>
                            </h3>
                            <p class="text-muted mb-0 small">Total Jenis Barang</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Total Stok -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-boxes text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0">
                                <?= number_format($totalStok) ?>
                            </h3>
                            <p class="text-muted mb-0 small">Total Stok</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Total User -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-people text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0">
                                <?= number_format($totalUser) ?>
                            </h3>
                            <p class="text-muted mb-0 small">Total User</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Pendapatan Hari Ini -->
        <div class="col-md-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-cash-stack text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0">Rp
                                <?= number_format($transaksiHariIni['pendapatan'], 0, ',', '.') ?>
                            </h3>
                            <p class="text-muted mb-0 small">Pendapatan Hari Ini (
                                <?= $transaksiHariIni['total'] ?> transaksi)
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isKasir()): ?>
        <!-- Kasir Dashboard -->
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <div class="bg-primary bg-opacity-10 d-inline-flex p-4 rounded-circle">
                            <i class="bi bi-cart3 text-primary" style="font-size: 48px;"></i>
                        </div>
                    </div>
                    <h4>Selamat Datang,
                        <?= htmlspecialchars($currentUser['nama_lengkap']) ?>!
                    </h4>
                    <p class="text-muted mb-4">Anda login sebagai Kasir. Mulai transaksi penjualan baru.</p>
                    <a href="/minimarket/kasir/transaksi.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-plus-circle me-2"></i>Mulai Transaksi
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if (isAdmin()): ?>
    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-lightning me-2"></i>Menu Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="/minimarket/admin/barang/" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-box-seam me-2"></i>Kelola Barang
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/minimarket/admin/users/" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-people me-2"></i>Kelola User
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/minimarket/admin/laporan/" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-file-earmark-text me-2"></i>Laporan Transaksi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>