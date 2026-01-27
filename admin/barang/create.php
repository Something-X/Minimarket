<?php
/**
 * Kelola Barang - Tambah
 * Form untuk menambah barang baru
 */
$pageTitle = 'Tambah Barang';
require_once __DIR__ . '/../../config/database.php';

$pdo = getConnection();
$error = '';
$formData = [
    'kode_barang' => '',
    'nama_barang' => '',
    'harga' => '',
    'stok' => ''
];

// Proses form submit SEBELUM include header (agar redirect bisa bekerja)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['kode_barang'] = trim($_POST['kode_barang'] ?? '');
    $formData['nama_barang'] = trim($_POST['nama_barang'] ?? '');
    $formData['harga'] = trim($_POST['harga'] ?? '');
    $formData['stok'] = trim($_POST['stok'] ?? '');

    // Validasi
    if (empty($formData['kode_barang'])) {
        $error = 'Kode barang harus diisi!';
    } elseif (empty($formData['nama_barang'])) {
        $error = 'Nama barang harus diisi!';
    } elseif (!is_numeric($formData['harga']) || $formData['harga'] < 0) {
        $error = 'Harga harus berupa angka positif!';
    } elseif (!is_numeric($formData['stok']) || $formData['stok'] < 0) {
        $error = 'Stok harus berupa angka positif!';
    } else {
        // Cek apakah kode sudah ada
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM barang WHERE kode_barang = ?");
        $stmt->execute([$formData['kode_barang']]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Kode barang sudah digunakan!';
        } else {
            // Insert barang baru
            try {
                $stmt = $pdo->prepare("INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $formData['kode_barang'],
                    $formData['nama_barang'],
                    $formData['harga'],
                    $formData['stok']
                ]);

                $_SESSION['success'] = 'Barang berhasil ditambahkan!';
                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $error = 'Gagal menyimpan data: ' . $e->getMessage();
            }
        }
    }
}

// Include header SETELAH proses form
require_once __DIR__ . '/../../includes/header.php';
requireAdmin();
?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Barang Baru</h6>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="kode_barang" class="form-label">Kode Barang <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="kode_barang" name="kode_barang"
                            value="<?= htmlspecialchars($formData['kode_barang']) ?>" placeholder="Contoh: MG001"
                            maxlength="20" required>
                        <div class="form-text">Kode unik untuk identifikasi barang</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                            value="<?= htmlspecialchars($formData['nama_barang']) ?>"
                            placeholder="Contoh: Minyak Goreng 1L" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="harga" name="harga"
                            value="<?= htmlspecialchars($formData['harga']) ?>" placeholder="0" min="0" step="100"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="stok" name="stok"
                            value="<?= htmlspecialchars($formData['stok']) ?>" placeholder="0" min="0" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>