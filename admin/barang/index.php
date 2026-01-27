<?php
/**
 * Kelola Barang - List
 * Menampilkan daftar semua barang
 */
$pageTitle = 'Kelola Barang';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/header.php';
requireAdmin();

$pdo = getConnection();

// Ambil pesan dari session
$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);

// Ambil semua barang
$stmt = $pdo->query("SELECT * FROM barang ORDER BY nama_barang ASC");
$barangs = $stmt->fetchAll();
?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        <?= htmlspecialchars($success) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-box-seam me-2"></i>Daftar Barang</h6>
        <a href="create.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Tambah Barang
        </a>
    </div>
    <div class="card-body">
        <?php if (empty($barangs)): ?>
            <div class="text-center py-5">
                <div class="text-muted mb-3">
                    <i class="bi bi-inbox" style="font-size: 48px;"></i>
                </div>
                <p class="text-muted">Belum ada data barang</p>
                <a href="create.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>Tambah Barang Pertama
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($barangs as $barang): ?>
                            <tr>
                                <td><code><?= htmlspecialchars($barang['kode_barang']) ?></code></td>
                                <td>
                                    <?= htmlspecialchars($barang['nama_barang']) ?>
                                </td>
                                <td class="text-end">Rp
                                    <?= number_format($barang['harga'], 0, ',', '.') ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($barang['stok'] <= 5 && $barang['stok'] > 0): ?>
                                        <span class="badge bg-warning">
                                            <?= $barang['stok'] ?>
                                        </span>
                                    <?php elseif ($barang['stok'] == 0): ?>
                                        <span class="badge bg-danger">Habis</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <?= $barang['stok'] ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?kode=<?= urlencode($barang['kode_barang']) ?>"
                                        class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm" title="Hapus" data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-kode="<?= htmlspecialchars($barang['kode_barang']) ?>"
                                        data-nama="<?= htmlspecialchars($barang['nama_barang']) ?>">
                                        <i class="bi bi-trash"></i>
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

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus barang <strong id="deleteNama"></strong>?</p>
                <p class="text-muted small">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="delete.php" method="POST" class="d-inline">
                    <input type="hidden" name="kode_barang" id="deleteKode">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Handle delete modal
    document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        document.getElementById('deleteKode').value = button.getAttribute('data-kode');
        document.getElementById('deleteNama').textContent = button.getAttribute('data-nama');
    });
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>