<?php
/**
 * Nota / Struk Transaksi
 * Halaman untuk mencetak nota transaksi
 * Desain responsif dan print-friendly
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

// Cek login
if (!isLoggedIn()) {
    header('Location: /minimarket/index.php');
    exit;
}

$id = $_GET['id'] ?? '';

if (empty($id)) {
    die('ID transaksi tidak valid');
}

$pdo = getConnection();

// Ambil data transaksi
$stmt = $pdo->prepare("
    SELECT t.*, u.nama_lengkap as kasir_nama 
    FROM transaksi t 
    JOIN users u ON t.id_user = u.id 
    WHERE t.id_transaksi = ?
");
$stmt->execute([$id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    die('Transaksi tidak ditemukan');
}

// Ambil detail transaksi
$stmt = $pdo->prepare("
    SELECT dt.*, b.nama_barang 
    FROM detail_transaksi dt 
    JOIN barang b ON dt.kode_barang = b.kode_barang 
    WHERE dt.id_transaksi = ?
");
$stmt->execute([$id]);
$details = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota #
        <?= $transaksi['id_transaksi'] ?> - Minimarket
    </title>
    <style>
        /* Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Consolas', 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            background: #f5f5f5;
            padding: 20px;
        }

        /* Nota Container */
        .nota-container {
            max-width: 320px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        .nota-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .nota-header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .nota-header p {
            font-size: 11px;
            color: #666;
        }

        /* Info */
        .nota-info {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #ccc;
        }

        .nota-info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }

        .nota-info-row .label {
            color: #666;
        }

        /* Items */
        .nota-items {
            margin-bottom: 15px;
        }

        .nota-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dotted #ddd;
        }

        .nota-item:last-child {
            border-bottom: none;
        }

        .nota-item-name {
            font-weight: bold;
            margin-bottom: 3px;
        }

        .nota-item-detail {
            display: flex;
            justify-content: space-between;
            color: #666;
            font-size: 11px;
        }

        /* Total */
        .nota-total {
            border-top: 2px dashed #333;
            padding-top: 15px;
            margin-bottom: 15px;
        }

        .nota-total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .nota-total-row.grand-total {
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #333;
        }

        /* Footer */
        .nota-footer {
            text-align: center;
            padding-top: 15px;
            border-top: 2px dashed #333;
            color: #666;
            font-size: 11px;
        }

        .nota-footer p {
            margin-bottom: 3px;
        }

        /* Actions - hide on print */
        .nota-actions {
            max-width: 320px;
            margin: 20px auto 0;
            display: flex;
            gap: 10px;
        }

        .nota-actions button,
        .nota-actions a {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-print {
            background: #2563eb;
            color: white;
        }

        .btn-print:hover {
            background: #1e40af;
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .nota-container {
                box-shadow: none;
                max-width: 100%;
                padding: 10px;
            }

            .nota-actions {
                display: none;
            }

            /* Optimal untuk thermal printer 58mm */
            @page {
                size: 58mm auto;
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div class="nota-container">
        <!-- Header -->
        <div class="nota-header">
            <h1>MINIMARKET</h1>
            <p>Jl. Contoh No. 123</p>
            <p>Telp: (021) 1234567</p>
        </div>

        <!-- Info Transaksi -->
        <div class="nota-info">
            <div class="nota-info-row">
                <span class="label">No. Transaksi</span>
                <span>#
                    <?= $transaksi['id_transaksi'] ?>
                </span>
            </div>
            <div class="nota-info-row">
                <span class="label">Tanggal</span>
                <span>
                    <?= date('d/m/Y', strtotime($transaksi['tanggal_transaksi'])) ?>
                </span>
            </div>
            <div class="nota-info-row">
                <span class="label">Jam</span>
                <span>
                    <?= date('H:i:s', strtotime($transaksi['tanggal_transaksi'])) ?>
                </span>
            </div>
            <div class="nota-info-row">
                <span class="label">Kasir</span>
                <span>
                    <?= htmlspecialchars($transaksi['kasir_nama']) ?>
                </span>
            </div>
        </div>

        <!-- Items -->
        <div class="nota-items">
            <?php
            $totalItem = 0;
            foreach ($details as $item):
                $totalItem += $item['qty'];
                ?>
                <div class="nota-item">
                    <div class="nota-item-name">
                        <?= htmlspecialchars($item['nama_barang']) ?>
                    </div>
                    <div class="nota-item-detail">
                        <span>
                            <?= $item['qty'] ?> x Rp
                            <?= number_format($item['harga_saat_transaksi'], 0, ',', '.') ?>
                        </span>
                        <span>Rp
                            <?= number_format($item['subtotal'], 0, ',', '.') ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Total -->
        <div class="nota-total">
            <div class="nota-total-row">
                <span>Total Item</span>
                <span>
                    <?= $totalItem ?> pcs
                </span>
            </div>
            <div class="nota-total-row grand-total">
                <span>TOTAL</span>
                <span>Rp
                    <?= number_format($transaksi['total_harga'], 0, ',', '.') ?>
                </span>
            </div>
        </div>

        <!-- Footer -->
        <div class="nota-footer">
            <p>================================</p>
            <p>Terima Kasih</p>
            <p>Atas Kunjungan Anda</p>
            <p>================================</p>
            <p style="margin-top: 10px;">
                <?= date('d/m/Y H:i:s') ?>
            </p>
        </div>
    </div>

    <!-- Actions -->
    <div class="nota-actions">
        <button class="btn-print" onclick="window.print()">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z" />
                <path
                    d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z" />
            </svg>
            Cetak (Ctrl+P)
        </button>
        <a href="/minimarket/kasir/transaksi.php" class="btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
            </svg>
            Kembali
        </a>
    </div>

    <script>
        // Auto print jika ada parameter autoprint
        if (window.location.search.includes('autoprint=1')) {
            window.print();
        }
    </script>
</body>

</html>