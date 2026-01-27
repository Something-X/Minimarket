=== Rules Pengembangan Aplikasi Kasir Minimarket (UKK SMK) ===

# Tujuan Aplikasi

Membangun aplikasi kasir minimarket sederhana, stabil, dan mudah dijelaskan, dengan fokus pada:

1. transaksi penjualan
2. manajemen barang
3. laporan transaksi

1️⃣ Prinsip Umum

1. Sederhana
2. Data historis tidak boleh berubah
3. Stok hanya berubah saat transaksi disimpan
4. Semua proses harus mudah dijelaskan (beri komen pada tiap fungsi)

2️⃣ Model Hak Akses User
Role: Admin
Hak akses:
-Kelola data barang (CRUD)
-Kelola user (kasir)
-Melihat laporan transaksi

Role: Kasir
Hak akses:
-Melakukan transaksi penjualan

❌Kasir tidak boleh:
-Mengubah data barang
-Menghapus transaksi yang sudah selesai

3️⃣ Model Tabel Database (Konseptual)
🧑 users
id_user (PK)
username
password
role (admin / kasir)

📦 barang
kode_barang (PK)
nama_barang
harga (harga saat ini)
stok

# Catatan penting:

Satu kode barang = satu jenis produk
Stok merepresentasikan jumlah unit barang

🧾 transaksi
id_transaksi (PK)
tanggal_transaksi
id_user (kasir)
total_harga

📋 detail_transaksi
id_detail (PK)
id_transaksi (FK)
kode_barang (FK)
harga_saat_transaksi
qty
subtotal

# Aturan penting:

harga_saat_transaksi wajib disimpan
Jangan ambil harga dari tabel barang untuk laporan lama

4️⃣ Aturan Kode Barang
Kode barang berdasarkan produk, bukan unit fisik
Contoh:
MG001 → Minyak Goreng A 1L (stok 20)
Jangan membuat kode berbeda untuk barang yang sama

5️⃣ Flow Transaksi Penjualan
Tahap 1: Keranjang (Belum Final)
Kasir memilih barang
Kasir input qty
Sistem menghitung subtotal & total
Stok belum berubah

Kasir boleh:
tambah barang
edit qty
hapus item

Validasi:
qty > 0
qty ≤ stok

Tahap 2: Simpan Transaksi (Final)
Saat tombol Simpan Transaksi ditekan:
Data transaksi disimpan ke tabel transaksi
Data detail disimpan ke detail_transaksi
Stok barang dikurangi sesuai qty
Transaksi dianggap selesai
⚠️ Ini satu-satunya momen stok berubah

Jika Transaksi Dibatalkan:
Data tidak disimpan
Stok tidak berubah
Tidak perlu rollback

6️⃣ Aturan Harga
Harga di tabel barang = harga saat ini
Harga di detail_transaksi = harga saat transaksi terjadi
Jika harga barang berubah:
Transaksi lama tidak ikut berubah

7️⃣ Aturan Edit & Error Handling
Kasir boleh edit qty sebelum transaksi disimpan
Transaksi yang sudah disimpan:
❌ tidak boleh diedit
❌ tidak boleh dihapus

Jika salah input:
batalkan sebelum submit
ulangi transaksi baru

8️⃣ Laporan Transaksi
Minimal menampilkan:
Tanggal transaksi
Nama kasir
Total transaksi
Filter:
Semua transaksi
(Opsional) per tanggal
Laporan bersifat read-only

9️⃣ Fitur yang Sengaja Tidak Dibuat
Diskon
Member
Multi cabang
Grafik kompleks
Edit transaksi lama


### UI RULES ###
1. Gunakan Bootstrap 5
2. Gunakan Bootstrap Icons
3. Gunakan warna biru sebagai warna utama
4. Gunakan warna putih sebagai warna latar belakang
5. Gunakan warna hitam sebagai warna teks
6. Gunakan warna abu-abu sebagai warna border
7. Gunakan warna hijau sebagai warna tombol sukses
8. Gunakan warna merah sebagai warna tombol danger
9. Gunakan warna kuning sebagai warna tombol warning
10. Gunakan warna biru sebagai warna tombol primary