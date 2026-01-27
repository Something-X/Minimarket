<?php
/**
 * Kelola Barang - Edit
 * Form untuk mengedit barang
 */
$pageTitle = 'Edit Barang';
require_once __DIR__ . '/../../config/database.php';

$pdo = getConnection();
$error = '';
$kode = $_GET['kode'] ?? '';

// Ambil data barang
$stmt = $pdo->prepare("SELECT * FROM barang WHERE kode_barang = ?");
$stmt->execute([$kode]);
$barang = $stmt->fetch();

if (!$barang) {
    $_SESSION['error'] = 'Barang tidak ditemukan!';
    header('Location: index.php');
    exit;
}

$formData = $barang;

// Proses form submit SEBELUM include header (agar redirect bisa bekerja)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['nama_barang'] = trim($_POST['nama_barang'] ?? '');
    $formData['harga'] = trim($_POST['harga'] ?? '');
    $formData['stok'] = trim($_POST['stok'] ?? '');

    // Validasi
    if (empty($formData['nama_barang'])) {
        $error = 'Nama barang harus diisi!';
    } elseif (!is_numeric($formData['harga']) || $formData['harga'] < 0) {
        $error = 'Harga harus berupa angka positif!';
    } elseif (!is_numeric($formData['stok']) || $formData['stok'] < 0) {
        $error = 'Stok harus berupa angka positif!';
    } else {
        // Update barang
        try {
            $stmt = $pdo->prepare("UPDATE barang SET nama_barang = ?, harga = ?, stok = ? WHERE kode_barang = ?");
            $stmt->execute([
                $formData['nama_barang'],
                $formData['harga'],
                $formData['stok'],
                $kode
            ]);

            $_SESSION['success'] = 'Barang berhasil diperbarui!';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Gagal menyimpan data: ' . $e->getMessage();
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
                <h6 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Barang</h6>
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
                        <label for="kode_barang" class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" id="kode_barang" value="<?= htmlspecialchars($kode) ?>"
                            disabled>
                        <div class="form-text">Kode barang tidak dapat diubah</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_barang" class="form-label">Nama Barang <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                            value="<?= htmlspecialchars($formData['nama_barang']) ?>" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="harga" name="harga"
                            value="<?= htmlspecialchars($formData['harga']) ?>" min="0" step="100" required>
                    </div>

                    <div class="mb-4">
                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="stok" name="stok"
                            value="<?= htmlspecialchars($formData['stok']) ?>" min="0" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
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