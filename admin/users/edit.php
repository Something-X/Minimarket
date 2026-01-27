<?php
/**
 * Kelola User - Edit
 * Form untuk mengedit user
 */
$pageTitle = 'Edit User';
require_once __DIR__ . '/../../config/database.php';

$pdo = getConnection();
$error = '';
$id = $_GET['id'] ?? '';

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['error'] = 'User tidak ditemukan!';
    header('Location: index.php');
    exit;
}

$formData = $user;

// Proses form submit SEBELUM include header (agar redirect bisa bekerja)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['nama_lengkap'] = trim($_POST['nama_lengkap'] ?? '');
    $formData['role'] = $_POST['role'] ?? 'kasir';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validasi
    if (empty($formData['nama_lengkap'])) {
        $error = 'Nama lengkap harus diisi!';
    } elseif (!in_array($formData['role'], ['admin', 'kasir'])) {
        $error = 'Role tidak valid!';
    } elseif (!empty($password) && strlen($password) < 4) {
        $error = 'Password minimal 4 karakter!';
    } elseif (!empty($password) && $password !== $password_confirm) {
        $error = 'Konfirmasi password tidak cocok!';
    } else {
        // Update user
        try {
            if (!empty($password)) {
                // Update dengan password baru
                $stmt = $pdo->prepare("UPDATE users SET nama_lengkap = ?, role = ?, password = ? WHERE id = ?");
                $stmt->execute([
                    $formData['nama_lengkap'],
                    $formData['role'],
                    $password,
                    $id
                ]);
            } else {
                // Update tanpa mengubah password
                $stmt = $pdo->prepare("UPDATE users SET nama_lengkap = ?, role = ? WHERE id = ?");
                $stmt->execute([
                    $formData['nama_lengkap'],
                    $formData['role'],
                    $id
                ]);
            }

            $_SESSION['success'] = 'User berhasil diperbarui!';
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
                <h6 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit User</h6>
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
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username"
                            value="<?= htmlspecialchars($user['username']) ?>" disabled>
                        <div class="form-text">Username tidak dapat diubah</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                            value="<?= htmlspecialchars($formData['nama_lengkap']) ?>" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="kasir" <?= $formData['role'] === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                            <option value="admin" <?= $formData['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <hr class="my-4">
                    <p class="text-muted small">Kosongkan password jika tidak ingin mengubah</p>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Minimal 4 karakter" minlength="4">
                    </div>

                    <div class="mb-4">
                        <label for="password_confirm" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                            placeholder="Ulangi password baru">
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