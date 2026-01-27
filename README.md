# 🛒 Aplikasi Kasir Minimarket

Aplikasi kasir minimarket sederhana berbasis web menggunakan PHP dan MySQL. Dibangun untuk keperluan UKK SMK dengan fokus pada transaksi penjualan, manajemen barang, dan laporan transaksi.

---

## 📋 Daftar Isi

- [Cara Menjalankan Project](#-cara-menjalankan-project)
- [Fitur Aplikasi](#-fitur-aplikasi)
- [Struktur Folder](#-struktur-folder)
- [Struktur Database](#-struktur-database)
- [Relasi Database](#-relasi-database)
- [User Default](#-user-default)
- [Use Case Diagram](#-use-case-diagram)
- [Flowchart Alur Kerja Sistem](#-flowchart-alur-kerja-sistem)

---

## 🚀 Cara Menjalankan Project

### Prasyarat

- **XAMPP** (Apache + MySQL + PHP)
- Browser modern (Chrome, Firefox, Edge, dll)

### Langkah-langkah

1. **Download dan Install XAMPP**
   - Download XAMPP dari [https://www.apachefriends.org/](https://www.apachefriends.org/)
   - Install sesuai instruksi

2. **Pindahkan Folder Project ke htdocs**
   ```
   C:\xampp\htdocs\minimarket
   ```
   Pastikan folder `minimarket` beserta seluruh isinya berada di dalam folder `htdocs`.

3. **Jalankan XAMPP Control Panel**
   - Buka XAMPP Control Panel
   - Start **Apache** (klik tombol Start)
   - Start **MySQL** (klik tombol Start)

4. **Buat Database**
   - Buka browser dan akses `http://localhost/phpmyadmin`
   - Klik tab **Import**
   - Pilih file `schema.sql` yang ada di folder project (`C:\xampp\htdocs\minimarket\schema.sql`)
   - Klik **Go** untuk mengeksekusi

   **Atau** jalankan manual:
   - Buat database baru dengan nama `minimarket`
   - Jalankan query dari file `schema.sql`

5. **Akses Aplikasi**
   - Buka browser
   - Ketik URL: `http://localhost/minimarket`
   - Login dengan user default (lihat bagian [User Default](#-user-default))

---

## ✨ Fitur Aplikasi

### 👨‍💼 Admin

| Fitur | Deskripsi |
|-------|-----------|
| **Manajemen Barang** | Tambah, edit, hapus, dan lihat data barang |
| **Manajemen User** | Tambah, edit, hapus, dan lihat data user (kasir) |
| **Laporan Transaksi** | Melihat semua transaksi dengan filter tanggal |
| **Detail Transaksi** | Melihat detail item pada setiap transaksi |

### 🧑‍💻 Kasir

| Fitur | Deskripsi |
|-------|-----------|
| **Transaksi Penjualan** | Melakukan transaksi penjualan barang |
| **Keranjang Belanja** | Tambah, edit qty, hapus item sebelum checkout |
| **Cetak Nota** | Mencetak nota transaksi setelah selesai |

### 🔒 Sistem Keamanan

- Login berdasarkan role (Admin/Kasir)
- Session management untuk autentikasi
- Pembatasan akses berdasarkan role

---

## 📁 Struktur Folder

```
minimarket/
│
├── 📄 index.php              # Halaman login
├── 📄 dashboard.php          # Dashboard setelah login
├── 📄 logout.php             # Proses logout
├── 📄 schema.sql             # File SQL untuk membuat database
├── 📄 CLAUDE.MD              # Dokumentasi development rules
│
├── 📂 config/
│   └── 📄 database.php       # Konfigurasi koneksi database (PDO)
│
├── 📂 includes/
│   ├── 📄 auth.php           # Fungsi autentikasi & session
│   ├── 📄 header.php         # Template header & navbar
│   └── 📄 footer.php         # Template footer
│
├── 📂 admin/                 # Modul khusus Admin
│   │
│   ├── 📂 barang/            # CRUD Data Barang
│   │   ├── 📄 index.php      # Daftar barang
│   │   ├── 📄 create.php     # Tambah barang
│   │   ├── 📄 edit.php       # Edit barang
│   │   └── 📄 delete.php     # Hapus barang
│   │
│   ├── 📂 users/             # CRUD Data User
│   │   ├── 📄 index.php      # Daftar user
│   │   ├── 📄 create.php     # Tambah user
│   │   ├── 📄 edit.php       # Edit user
│   │   └── 📄 delete.php     # Hapus user
│   │
│   └── 📂 laporan/           # Laporan Transaksi
│       ├── 📄 index.php      # Daftar transaksi
│       └── 📄 detail.php     # Detail transaksi
│
└── 📂 kasir/                 # Modul khusus Kasir
    │
    ├── 📄 transaksi.php      # Halaman transaksi penjualan
    ├── 📄 nota.php           # Halaman cetak nota
    │
    └── 📂 api/               # API untuk transaksi (AJAX)
        ├── 📄 cari_barang.php       # Pencarian barang
        └── 📄 simpan_transaksi.php  # Simpan transaksi
```

---

## 🗄️ Struktur Database

Database: `minimarket`

### Tabel `users`

Menyimpan data pengguna aplikasi (admin dan kasir).

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id` | INT (PK, AI) | ID unik user |
| `username` | VARCHAR(50) | Username untuk login (unique) |
| `password` | VARCHAR(100) | Password (plain text) |
| `nama_lengkap` | VARCHAR(100) | Nama lengkap user |
| `role` | ENUM('admin', 'kasir') | Hak akses user |
| `created_at` | TIMESTAMP | Waktu pembuatan akun |

---

### Tabel `barang`

Menyimpan data master barang.

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `kode_barang` | VARCHAR(20) (PK) | Kode unik barang |
| `nama_barang` | VARCHAR(100) | Nama barang |
| `harga` | DECIMAL(12,2) | Harga jual saat ini |
| `stok` | INT | Jumlah stok tersedia |

---

### Tabel `transaksi`

Menyimpan header transaksi penjualan.

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_transaksi` | INT (PK, AI) | ID unik transaksi |
| `tanggal_transaksi` | DATETIME | Waktu transaksi |
| `id_user` | INT (FK) | ID kasir yang melakukan transaksi |
| `total_harga` | DECIMAL(12,2) | Total harga transaksi |

---

### Tabel `detail_transaksi`

Menyimpan detail item dalam setiap transaksi.

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_detail` | INT (PK, AI) | ID unik detail |
| `id_transaksi` | INT (FK) | ID transaksi |
| `kode_barang` | VARCHAR(20) (FK) | Kode barang yang dibeli |
| `harga_saat_transaksi` | DECIMAL(12,2) | Harga barang saat transaksi |
| `qty` | INT | Jumlah barang yang dibeli |
| `subtotal` | DECIMAL(12,2) | Subtotal (harga × qty) |

---

## 🔗 Relasi Database

```
┌─────────────┐       ┌──────────────────┐       ┌─────────────────────┐
│   users     │       │    transaksi     │       │  detail_transaksi   │
├─────────────┤       ├──────────────────┤       ├─────────────────────┤
│ id (PK)     │◄──────│ id_user (FK)     │       │ id_detail (PK)      │
│ username    │       │ id_transaksi (PK)│◄──────│ id_transaksi (FK)   │
│ password    │       │ tanggal_transaksi│       │ kode_barang (FK)    │──────►┌────────────┐
│ nama_lengkap│       │ total_harga      │       │ harga_saat_transaksi│       │   barang   │
│ role        │       └──────────────────┘       │ qty                 │       ├────────────┤
│ created_at  │                                  │ subtotal            │       │kode_barang │
└─────────────┘                                  └─────────────────────┘       │(PK)        │
                                                                               │nama_barang │
                                                                               │harga       │
                                                                               │stok        │
                                                                               └────────────┘
```

### Penjelasan Relasi

1. **users → transaksi** (One-to-Many)
   - Satu user (kasir) dapat melakukan banyak transaksi
   - `id_user` di tabel `transaksi` merujuk ke `id` di tabel `users`

2. **transaksi → detail_transaksi** (One-to-Many)
   - Satu transaksi dapat memiliki banyak detail item
   - `id_transaksi` di tabel `detail_transaksi` merujuk ke `id_transaksi` di tabel `transaksi`

3. **barang → detail_transaksi** (One-to-Many)
   - Satu barang dapat muncul di banyak detail transaksi
   - `kode_barang` di tabel `detail_transaksi` merujuk ke `kode_barang` di tabel `barang`

### ⚠️ Catatan Penting

- **Harga disimpan saat transaksi**: `harga_saat_transaksi` di tabel `detail_transaksi` menyimpan harga pada saat transaksi terjadi. Ini memastikan laporan historis tetap akurat meskipun harga barang berubah.
- **Stok berkurang saat checkout**: Stok hanya berkurang ketika transaksi berhasil disimpan/checkout.

---

## 👤 User Default

Setelah menjalankan `schema.sql`, aplikasi memiliki 2 user default:

| Username | Password | Role | Nama Lengkap |
|----------|----------|------|--------------|
| `admin` | `admin123` | Admin | Administrator |
| `kasir1` | `kasir123` | Kasir | Kasir Utama |

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP (Native)
- **Database**: MySQL dengan PDO
- **Frontend**: HTML, CSS, JavaScript
- **Framework CSS**: Bootstrap 5
- **Icons**: Bootstrap Icons

---

## � Use Case Diagram

Diagram berikut menunjukkan aktor dan fungsionalitas yang tersedia dalam sistem:

```mermaid
flowchart LR
    subgraph Actors
        Admin((👨‍💼 Admin))
        Kasir((🧑‍💻 Kasir))
    end

    subgraph System["🛒 Sistem Kasir Minimarket"]
        UC1[Login]
        UC2[Logout]
        
        subgraph AdminFeatures["Fitur Admin"]
            UC3[Kelola Data Barang]
            UC4[Kelola Data User]
            UC5[Lihat Laporan Transaksi]
            UC6[Lihat Detail Transaksi]
        end
        
        subgraph KasirFeatures["Fitur Kasir"]
            UC7[Lakukan Transaksi]
            UC8[Cari Barang]
            UC9[Kelola Keranjang]
            UC10[Cetak Nota]
        end
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6

    Kasir --> UC1
    Kasir --> UC2
    Kasir --> UC7
    Kasir --> UC8
    Kasir --> UC9
    Kasir --> UC10
```

### Deskripsi Use Case

| Aktor | Use Case | Deskripsi |
|-------|----------|-----------|
| Admin | Kelola Data Barang | CRUD (Create, Read, Update, Delete) data barang |
| Admin | Kelola Data User | CRUD data user/kasir |
| Admin | Lihat Laporan Transaksi | Melihat daftar semua transaksi dengan filter tanggal |
| Admin | Lihat Detail Transaksi | Melihat detail item dari transaksi tertentu |
| Kasir | Lakukan Transaksi | Memproses transaksi penjualan |
| Kasir | Cari Barang | Mencari barang berdasarkan kode/nama |
| Kasir | Kelola Keranjang | Tambah, edit qty, hapus item di keranjang |
| Kasir | Cetak Nota | Mencetak nota setelah transaksi selesai |
| Semua | Login | Masuk ke sistem dengan username & password |
| Semua | Logout | Keluar dari sistem |

---

## 🔄 Flowchart Alur Kerja Sistem

### Flowchart Login & Routing

```mermaid
flowchart TD
    A([🚀 Start]) --> B[Buka Aplikasi]
    B --> C{Sudah Login?}
    
    C -->|Tidak| D[Tampilkan Halaman Login]
    D --> E[Input Username & Password]
    E --> F{Validasi Login}
    
    F -->|Gagal| G[Tampilkan Pesan Error]
    G --> D
    
    F -->|Berhasil| H{Cek Role User}
    
    H -->|Admin| I[Redirect ke Dashboard Admin]
    H -->|Kasir| J[Redirect ke Halaman Transaksi]
    
    C -->|Ya| K{Cek Role}
    K -->|Admin| I
    K -->|Kasir| J
    
    I --> L[Menu Admin:<br/>- Kelola Barang<br/>- Kelola User<br/>- Laporan]
    J --> M[Halaman Transaksi Kasir]
    
    L --> N{Logout?}
    M --> N
    
    N -->|Ya| O[Hapus Session]
    O --> D
    N -->|Tidak| P([Lanjut Menggunakan Sistem])
```

---

### Flowchart Transaksi Penjualan

```mermaid
flowchart TD
    A([🛒 Mulai Transaksi]) --> B[Kasir Login]
    B --> C[Halaman Transaksi]
    
    C --> D[Cari/Scan Barang]
    D --> E{Barang Ditemukan?}
    
    E -->|Tidak| F[Tampilkan Pesan Error]
    F --> D
    
    E -->|Ya| G[Tampilkan Info Barang]
    G --> H[Input Qty]
    
    H --> I{Qty Valid?<br/>qty > 0 && qty ≤ stok}
    
    I -->|Tidak| J[Tampilkan Pesan Error]
    J --> H
    
    I -->|Ya| K[Tambah ke Keranjang]
    K --> L[Hitung Subtotal & Total]
    
    L --> M{Tambah Barang Lagi?}
    
    M -->|Ya| D
    M -->|Tidak| N{Aksi Keranjang}
    
    N -->|Edit Qty| O[Update Qty Item]
    O --> L
    
    N -->|Hapus Item| P[Hapus dari Keranjang]
    P --> L
    
    N -->|Batal| Q[Kosongkan Keranjang]
    Q --> C
    
    N -->|Simpan| R{Keranjang Kosong?}
    
    R -->|Ya| S[Tampilkan Pesan Error]
    S --> C
    
    R -->|Tidak| T[/Simpan Transaksi ke DB/]
    
    T --> U[Insert ke tabel transaksi]
    U --> V[Insert ke tabel detail_transaksi]
    V --> W[Update Stok Barang]
    W --> X[Transaksi Berhasil]
    
    X --> Y{Cetak Nota?}
    
    Y -->|Ya| Z[Tampilkan & Cetak Nota]
    Z --> AA([✅ Selesai])
    
    Y -->|Tidak| AA
```

---

### Flowchart Manajemen Barang (Admin)

```mermaid
flowchart TD
    A([📦 Kelola Barang]) --> B[Lihat Daftar Barang]
    
    B --> C{Pilih Aksi}
    
    C -->|Tambah| D[Form Tambah Barang]
    D --> E[Input: Kode, Nama, Harga, Stok]
    E --> F{Data Valid?}
    F -->|Tidak| G[Tampilkan Error]
    G --> D
    F -->|Ya| H[Simpan ke Database]
    H --> B
    
    C -->|Edit| I[Pilih Barang]
    I --> J[Form Edit Barang]
    J --> K[Update Data]
    K --> L{Data Valid?}
    L -->|Tidak| M[Tampilkan Error]
    M --> J
    L -->|Ya| N[Update Database]
    N --> B
    
    C -->|Hapus| O[Pilih Barang]
    O --> P{Konfirmasi Hapus?}
    P -->|Tidak| B
    P -->|Ya| Q[Hapus dari Database]
    Q --> B
    
    C -->|Kembali| R([🏠 Dashboard])
```

---

### Flowchart Laporan Transaksi (Admin)

```mermaid
flowchart TD
    A([📊 Laporan Transaksi]) --> B[Tampilkan Daftar Transaksi]
    
    B --> C{Filter Tanggal?}
    
    C -->|Ya| D[Input Tanggal Awal & Akhir]
    D --> E[Filter Data Transaksi]
    E --> B
    
    C -->|Tidak| F{Pilih Aksi}
    
    F -->|Lihat Detail| G[Pilih Transaksi]
    G --> H[Tampilkan Detail Transaksi]
    H --> I[Daftar Item:<br/>- Nama Barang<br/>- Qty<br/>- Harga<br/>- Subtotal]
    I --> J{Kembali?}
    J -->|Ya| B
    
    F -->|Kembali| K([🏠 Dashboard])
```

---

## �📝 Lisensi

Project ini dibuat untuk keperluan UKK SMK.

---

*Dibuat dengan ❤️ untuk pembelajaran*
