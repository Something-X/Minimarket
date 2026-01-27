<?php
/**
 * Laporan Transaksi
 * Menampilkan daftar transaksi dengan filter tanggal
 */
$pageTitle = 'Laporan Transaksi';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/header.php';
requireAdmin();

$pdo = getConnection();

// Filter tanggal
$tanggalDari = $_GET['dari'] ?? date('Y-m-01'); // Default: awal bulan ini
$tanggalSampai = $_GET['sampai'] ?? date('Y-m-d'); // Default: hari ini

// Query transaksi dengan filter
$sql = "SELECT t.*, u.nama_lengkap as kasir_nama 
        FROM transaksi t 
        JOIN users u ON t.id_user = u.id 
        WHERE DATE(t.tanggal_transaksi) BETWEEN ? AND ?
        ORDER BY t.tanggal_transaksi DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$tanggalDari, $tanggalSampai]);
$transaksis = $stmt->fetchAll();

// Total pendapatan
$totalPendapatan = array_sum(array_column($transaksis, 'total_harga'));
?>

<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Tanggal</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="dari" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="dari" name="dari"
                    value="<?= htmlspecialchars($tanggalDari) ?>">
            </div>
            <div class="col-md-4">
                <label for="sampai" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="sampai" name="sampai"
                    value="<?= htmlspecialchars($tanggalSampai) ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 opacity-75">Total Transaksi</h6>
                        <h3 class="mb-0">
                            <?= count($transaksis) ?>
                        </h3>
                    </div>
                    <i class="bi bi-receipt fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 opacity-75">Total Pendapatan</h6>
                        <h3 class="mb-0">Rp
                            <?= number_format($totalPendapatan, 0, ',', '.') ?>
                        </h3>
                    </div>
                    <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Daftar Transaksi</h6>
    </div>
    <div class="card-body">
        <?php if (empty($transaksis)): ?>
            <div class="text-center py-5">
                <div class="text-muted mb-3">
                    <i class="bi bi-inbox" style="font-size: 48px;"></i>
                </div>
                <p class="text-muted">Tidak ada transaksi pada periode ini</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal & Waktu</th>
                            <th>Kasir</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksis as $trx): ?>
                            <tr>
                                <td><code>#<?= $trx['id_transaksi'] ?></code></td>
                                <td>
                                    <?= date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($trx['kasir_nama']) ?>
                                </td>
                                <td class="text-end fw-bold">Rp
                                    <?= number_format($trx['total_harga'], 0, ',', '.') ?>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#detailModal" data-id="<?= $trx['id_transaksi'] ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Transaksi <span id="detailId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="detailContent" class="text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Handle detail modal
    document.getElementById('detailModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');

        document.getElementById('detailId').textContent = '#' + id;
        document.getElementById('detailContent').innerHTML = `
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;

        // Fetch detail transaksi
        fetch('detail.php?id=' + id)
            .then(response => response.text())
            .then(html => {
                document.getElementById('detailContent').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('detailContent').innerHTML = '<p class="text-danger">Gagal memuat detail</p>';
            });
    });
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>