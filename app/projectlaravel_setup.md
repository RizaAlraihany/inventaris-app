# Setup Project Laravel - Sistem Inventaris

## File Structure Yang Sudah Dibuat

```
ProjectLaravel/
├── app/
│   ├── Http/Controllers/
│   │   ├── inventarisController.php
│   │   ├── pelangganController.php
│   │   └── TransaksiController.php
│   └── Models/
│       ├── inventaris.php
│       ├── pelanggan.php
│       ├── transaksi.php
│       └── TransaksiDetail.php
├── database/
│   ├── migrations/
│   │   ├── 2025_03_21_231447_create_inventaris_table.php
│   │   ├── 2025_03_21_232000_create_pelanggan_table.php
│   │   ├── 2025_03_24_223249_create_transaksis_table.php
│   │   └── 2025_03_24_223300_create_transaksi_details_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── components/
│   │   ├── layout.blade.php
│   │   ├── navbar.blade.php
│   │   └── sidebar.blade.php
│   ├── inventaris/
│   │   ├── index.blade.php
│   │   └── create.blade.php
│   ├── pelanggan/
│   │   ├── index.blade.php
│   │   └── create.blade.php
│   ├── transaksi/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── dashboard.blade.php
├── routes/
│   └── web.php
├── .env.example
└── README.md
```

## Langkah Setup

### 1. Install Dependencies

```bash
cd ProjectLaravel
composer install
npm install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup (SQLite)

```bash
touch database/database.sqlite
```

### 4. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

### 5. Build Assets

```bash
npm run dev
```

### 6. Start Server

```bash
php artisan serve
```

## Fitur Yang Tersedia

### 1. Dashboard

-   Ringkasan total inventaris, pelanggan, transaksi
-   Pendapatan hari ini
-   Transaksi terbaru
-   Alert stok rendah

### 2. Inventaris Management

-   CRUD barang inventaris
-   Kategori barang
-   Tracking stok
-   Harga beli & jual
-   Supplier information
-   Status aktif/tidak aktif

### 3. Pelanggan Management

-   CRUD data pelanggan
-   Generate kode pelanggan otomatis
-   Data lengkap pelanggan
-   Status pelanggan

### 4. Transaksi Management

-   Buat transaksi penjualan
-   Multiple items per transaksi
-   Auto calculate subtotal, diskon, pajak
-   Status pembayaran (pending/lunas/batal)
-   Multiple payment methods
-   Auto-generate transaction number

## Sample Data

Seeder akan membuat:

-   1 admin user (admin@inventaris.com / password)
-   5 sample inventaris items
-   5 sample customers

## URLs Penting

-   Dashboard: `/`
-   Inventaris: `/inventaris`
-   Pelanggan: `/pelanggan`
-   Transaksi: `/transaksi`

## Database Models & Relationships

### Inventaris

-   id, kode_barang, nama_barang, kategori, stok, harga_beli, harga_jual, dll
-   hasMany TransaksiDetail

### Pelanggan

-   id, kode_pelanggan, nama, email, telepon, alamat, dll
-   hasMany Transaksi

### Transaksi

-   id, no_transaksi, pelanggan_id, total_bayar, status_pembayaran, dll
-   belongsTo Pelanggan
-   hasMany TransaksiDetail

### TransaksiDetail

-   id, transaksi_id, inventaris_id, jumlah, harga_satuan, subtotal
-   belongsTo Transaksi, Inventaris

## UI Framework

-   Bootstrap 5
-   Font Awesome icons
-   Alpine.js for interactivity
-   Responsive design

Sistem sudah lengkap dan siap digunakan untuk manajemen inventaris, pelanggan, dan transaksi!
