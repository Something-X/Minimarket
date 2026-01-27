<?php
/**
 * Kelola User - Tambah
 * Form untuk menambah user baru
 */
$pageTitle = 'Tambah User';
require_once __DIR__ . '/../../config/database.php';

$pdo = getConnection();
$error = '';
$formData = [
    'username' => '',
    'nama_lengkap' => '',
    'role' => 'kasir'
];

// Proses form submit SEBELUM include header (agar redirect bisa bekerja)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['username'] = trim($_POST['username'] ?? '');
    $formData['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    $formData['role'] = $_POST['role'] ?? 'kasir';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validasi
    if (empty($formData['username'])) {
        $error = 'Username harus diisi!';
    } elseif (empty($formData['nama_lengkap'])) {
        $error = 'Nama lengkap harus diisi!';
    } elseif (empty($password)) {
        $error = 'Password harus diisi!';
    } elseif (strlen($password) < 4) {
        $error = 'Password minimal 4 karakter!';
    } elseif ($password !== $password_confirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (!in_array($formData['role'], ['admin', 'kasir'])) {
        $error = 'Role tidak valid!';
    } else {
        // Cek apakah username sudah ada
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
        $stmt->execute([$formData['username']]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Username sudah digunakan!';
        } else {
            // Insert user baru (password plain text sesuai spesifikasi)
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $formData['username'],
                    $password, // Plain text sesuai spesifikasi
                    $formData['nama_lengkap'],
                    $formData['role']
                ]);

                $_SESSION['success'] = 'User berhasil ditambahkan!';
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
                <h6 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah User Baru</h6>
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
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="<?= htmlspecialchars($formData['username']) ?>" placeholder="Masukkan username"
                            maxlength="50" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                            value="<?= htmlspecialchars($formData['nama_lengkap']) ?>"
                            placeholder="Masukkan nama lengkap" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="kasir" <?= $formData['role'] === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                            <option value="admin" <?= $formData['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Minimal 4 karakter" minlength="4" required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirm" class="form-label">Konfirmasi Password <span
                                class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                            placeholder="Ulangi password" required>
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