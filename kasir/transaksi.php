<?php
/**
 * Transaksi Kasir
 * Halaman POS untuk melakukan transaksi penjualan
 * Fitur: Cari barang, tambah ke keranjang, simpan transaksi
 */
$pageTitle = 'Transaksi Penjualan';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

// Kasir dan Admin boleh akses
if (!isLoggedIn()) {
    header('Location: /minimarket/index.php');
    exit;
}

$pdo = getConnection();
?>

<style>
    /* Custom styles untuk halaman transaksi */
    .product-search {
        position: relative;
    }

    .search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid #e2e8f0;
        border-top: none;
        border-radius: 0 0 8px 8px;
        max-height: 300px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .search-results.show {
        display: block;
    }

    .search-item {
        padding: 12px 15px;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.2s;
    }

    .search-item:hover {
        background: #f8fafc;
    }

    .search-item:last-child {
        border-bottom: none;
    }

    .search-item .code {
        font-size: 12px;
        color: #64748b;
    }

    .search-item .price {
        color: #10b981;
        font-weight: 600;
    }

    .search-item .stock {
        font-size: 12px;
    }

    .cart-table th {
        background: #f8fafc;
    }

    .qty-input {
        width: 70px;
        text-align: center;
    }

    .total-section {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: white;
        border-radius: 12px;
        padding: 25px;
    }

    .total-section .total-label {
        font-size: 14px;
        opacity: 0.9;
    }

    .total-section .total-amount {
        font-size: 32px;
        font-weight: 700;
    }

    .btn-simpan {
        background: #10b981;
        border: none;
        padding: 15px 30px;
        font-size: 18px;
        font-weight: 600;
    }

    .btn-simpan:hover {
        background: #059669;
    }

    .btn-batal {
        background: #ef4444;
        border: none;
        padding: 15px 30px;
        font-size: 18px;
    }

    .btn-batal:hover {
        background: #dc2626;
    }

    .empty-cart {
        padding: 60px 20px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-cart i {
        font-size: 64px;
        margin-bottom: 15px;
    }
</style>

<div class="row">
    <!-- Left: Pencarian & Keranjang -->
    <div class="col-lg-8">
        <!-- Pencarian Barang -->
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-search me-2"></i>Cari Barang</h6>
            </div>
            <div class="card-body">
                <div class="product-search">
                    <input type="text" class="form-control form-control-lg" id="searchBarang"
                        placeholder="Ketik kode atau nama barang..." autocomplete="off">
                    <div class="search-results" id="searchResults"></div>
                </div>
            </div>
        </div>

        <!-- Keranjang -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h6>
                <span class="badge bg-primary" id="cartCount">0 item</span>
            </div>
            <div class="card-body p-0">
                <div id="emptyCart" class="empty-cart">
                    <i class="bi bi-cart-x"></i>
                    <p>Keranjang masih kosong</p>
                    <small>Cari dan pilih barang untuk menambahkan ke keranjang</small>
                </div>

                <div id="cartTable" class="table-responsive" style="display: none;">
                    <table class="table table-hover align-middle mb-0 cart-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center" style="width: 120px;">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody id="cartBody">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Total & Aksi -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <!-- Total -->
                <div class="total-section mb-4">
                    <div class="total-label">Total Pembayaran</div>
                    <div class="total-amount" id="totalAmount">Rp 0</div>
                </div>

                <!-- Info Kasir -->
                <div class="mb-4">
                    <small class="text-muted">Kasir</small>
                    <div class="fw-bold">
                        <?= htmlspecialchars($currentUser['nama_lengkap']) ?>
                    </div>
                </div>

                <div class="mb-4">
                    <small class="text-muted">Tanggal</small>
                    <div class="fw-bold">
                        <?= date('d F Y, H:i') ?>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-success btn-simpan" id="btnSimpan" disabled>
                        <i class="bi bi-check-circle me-2"></i>Simpan Transaksi
                    </button>
                    <button type="button" class="btn btn-danger btn-batal" id="btnBatal" disabled>
                        <i class="bi bi-x-circle me-2"></i>Batalkan
                    </button>
                </div>
            </div>
        </div>

        <!-- Shortcut Keys -->
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-keyboard me-2"></i>Shortcut</h6>
                <div class="small text-muted">
                    <div class="mb-1"><kbd>F2</kbd> Focus pencarian</div>
                    <div class="mb-1"><kbd>F8</kbd> Simpan transaksi</div>
                    <div><kbd>Esc</kbd> Batalkan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Simpan -->
<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle me-2"></i>Konfirmasi Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menyimpan transaksi ini?</p>
                <div class="alert alert-info mb-0">
                    <div class="d-flex justify-content-between">
                        <span>Total Item:</span>
                        <strong id="confirmItems">0</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Total Harga:</span>
                        <strong id="confirmTotal">Rp 0</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnKonfirmSimpan">
                    <i class="bi bi-check-circle me-1"></i>Ya, Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sukses -->
<div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="bi bi-check-circle-fill me-2"></i>Transaksi Berhasil!</h5>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 64px;"></i>
                </div>
                <h5>Transaksi telah disimpan</h5>
                <p class="text-muted mb-0">ID Transaksi: <strong id="successTransaksiId"></strong></p>
            </div>
            <div class="modal-footer justify-content-center">
                <a href="#" class="btn btn-primary" id="btnCetakNota" target="_blank">
                    <i class="bi bi-printer me-1"></i>Cetak Nota
                </a>
                <button type="button" class="btn btn-success" id="btnTransaksiBaru">
                    <i class="bi bi-plus-circle me-1"></i>Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Data keranjang
    let cart = [];

    // Format rupiah
    function formatRupiah(num) {
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    // Update tampilan keranjang
    function updateCartDisplay() {
        const tbody = document.getElementById('cartBody');
        const emptyCart = document.getElementById('emptyCart');
        const cartTable = document.getElementById('cartTable');
        const cartCount = document.getElementById('cartCount');
        const totalAmount = document.getElementById('totalAmount');
        const btnSimpan = document.getElementById('btnSimpan');
        const btnBatal = document.getElementById('btnBatal');

        if (cart.length === 0) {
            emptyCart.style.display = 'block';
            cartTable.style.display = 'none';
            cartCount.textContent = '0 item';
            totalAmount.textContent = 'Rp 0';
            btnSimpan.disabled = true;
            btnBatal.disabled = true;
            return;
        }

        emptyCart.style.display = 'none';
        cartTable.style.display = 'block';
        btnSimpan.disabled = false;
        btnBatal.disabled = false;

        let html = '';
        let total = 0;
        let itemCount = 0;

        cart.forEach((item, index) => {
            const subtotal = item.harga * item.qty;
            total += subtotal;
            itemCount += item.qty;

            html += `
            <tr>
                <td>
                    <div class="fw-bold">${item.nama_barang}</div>
                    <small class="text-muted">${item.kode_barang}</small>
                </td>
                <td class="text-end">${formatRupiah(item.harga)}</td>
                <td class="text-center">
                    <div class="input-group input-group-sm justify-content-center">
                        <button class="btn btn-outline-secondary" type="button" onclick="updateQty(${index}, -1)">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" class="form-control qty-input" value="${item.qty}" 
                               min="1" max="${item.stok}" onchange="setQty(${index}, this.value)">
                        <button class="btn btn-outline-secondary" type="button" onclick="updateQty(${index}, 1)">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <small class="text-muted">Stok: ${item.stok}</small>
                </td>
                <td class="text-end fw-bold">${formatRupiah(subtotal)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeItem(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        });

        tbody.innerHTML = html;
        cartCount.textContent = itemCount + ' item';
        totalAmount.textContent = formatRupiah(total);
    }

    // Tambah ke keranjang
    function addToCart(item) {
        // Cek apakah sudah ada di keranjang
        const existingIndex = cart.findIndex(c => c.kode_barang === item.kode_barang);

        if (existingIndex >= 0) {
            // Tambah qty jika belum melebihi stok
            if (cart[existingIndex].qty < item.stok) {
                cart[existingIndex].qty++;
            } else {
                alert('Stok tidak mencukupi!');
                return;
            }
        } else {
            // Tambah item baru
            cart.push({
                kode_barang: item.kode_barang,
                nama_barang: item.nama_barang,
                harga: parseFloat(item.harga),
                stok: parseInt(item.stok),
                qty: 1
            });
        }

        updateCartDisplay();
        document.getElementById('searchBarang').value = '';
        document.getElementById('searchBarang').focus();
    }

    // Update qty
    function updateQty(index, delta) {
        const newQty = cart[index].qty + delta;
        if (newQty >= 1 && newQty <= cart[index].stok) {
            cart[index].qty = newQty;
            updateCartDisplay();
        } else if (newQty > cart[index].stok) {
            alert('Stok tidak mencukupi!');
        }
    }

    // Set qty langsung
    function setQty(index, value) {
        const qty = parseInt(value);
        if (qty >= 1 && qty <= cart[index].stok) {
            cart[index].qty = qty;
            updateCartDisplay();
        } else if (qty > cart[index].stok) {
            alert('Stok tidak mencukupi!');
            cart[index].qty = cart[index].stok;
            updateCartDisplay();
        } else {
            cart[index].qty = 1;
            updateCartDisplay();
        }
    }

    // Hapus item
    function removeItem(index) {
        cart.splice(index, 1);
        updateCartDisplay();
    }

    // Bersihkan keranjang
    function clearCart() {
        cart = [];
        updateCartDisplay();
    }

    // Pencarian barang
    let searchTimeout;
    document.getElementById('searchBarang').addEventListener('input', function () {
        const query = this.value.trim();
        const resultsDiv = document.getElementById('searchResults');

        clearTimeout(searchTimeout);

        if (query.length < 2) {
            resultsDiv.classList.remove('show');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch('/minimarket/kasir/api/cari_barang.php?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        resultsDiv.innerHTML = '<div class="search-item text-muted">Barang tidak ditemukan</div>';
                    } else {
                        let html = '';
                        data.forEach(item => {
                            const stockClass = item.stok > 0 ? 'text-success' : 'text-danger';
                            const stockText = item.stok > 0 ? `Stok: ${item.stok}` : 'Habis';
                            html += `
                            <div class="search-item" onclick='addToCart(${JSON.stringify(item)})'>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="fw-bold">${item.nama_barang}</div>
                                        <div class="code">${item.kode_barang}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="price">${formatRupiah(item.harga)}</div>
                                        <div class="stock ${stockClass}">${stockText}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                        });
                        resultsDiv.innerHTML = html;
                    }
                    resultsDiv.classList.add('show');
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }, 300);
    });

    // Tutup hasil pencarian saat klik di luar
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.product-search')) {
            document.getElementById('searchResults').classList.remove('show');
        }
    });

    // Tombol Simpan
    document.getElementById('btnSimpan').addEventListener('click', function () {
        const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
        const itemCount = cart.reduce((sum, item) => sum + item.qty, 0);

        document.getElementById('confirmItems').textContent = itemCount + ' item';
        document.getElementById('confirmTotal').textContent = formatRupiah(total);

        new bootstrap.Modal(document.getElementById('confirmModal')).show();
    });

    // Konfirmasi Simpan
    document.getElementById('btnKonfirmSimpan').addEventListener('click', function () {
        // Disable button
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

        const data = {
            items: cart.map(item => ({
                kode_barang: item.kode_barang,
                harga: item.harga,
                qty: item.qty
            }))
        };

        fetch('/minimarket/kasir/api/simpan_transaksi.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
            .then(response => response.json())
            .then(result => {
                bootstrap.Modal.getInstance(document.getElementById('confirmModal')).hide();

                if (result.success) {
                    document.getElementById('successTransaksiId').textContent = '#' + result.id_transaksi;
                    document.getElementById('btnCetakNota').href = '/minimarket/kasir/nota.php?id=' + result.id_transaksi;
                    new bootstrap.Modal(document.getElementById('successModal')).show();
                    clearCart();
                } else {
                    alert('Gagal menyimpan transaksi: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan transaksi');
            })
            .finally(() => {
                document.getElementById('btnKonfirmSimpan').disabled = false;
                document.getElementById('btnKonfirmSimpan').innerHTML = '<i class="bi bi-check-circle me-1"></i>Ya, Simpan';
            });
    });

    // Tombol Batalkan
    document.getElementById('btnBatal').addEventListener('click', function () {
        if (confirm('Apakah Anda yakin ingin membatalkan transaksi ini?')) {
            clearCart();
        }
    });

    // Transaksi Baru
    document.getElementById('btnTransaksiBaru').addEventListener('click', function () {
        bootstrap.Modal.getInstance(document.getElementById('successModal')).hide();
        document.getElementById('searchBarang').focus();
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function (e) {
        // F2 - Focus pencarian
        if (e.key === 'F2') {
            e.preventDefault();
            document.getElementById('searchBarang').focus();
        }
        // F8 - Simpan transaksi
        if (e.key === 'F8') {
            e.preventDefault();
            if (!document.getElementById('btnSimpan').disabled) {
                document.getElementById('btnSimpan').click();
            }
        }
        // Escape - Batalkan
        if (e.key === 'Escape') {
            if (!document.getElementById('btnBatal').disabled) {
                document.getElementById('btnBatal').click();
            }
        }
    });

    // Focus pada pencarian saat halaman dimuat
    document.getElementById('searchBarang').focus();
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>