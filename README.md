
# Sistem Inventaris Laravel

Sistem manajemen inventaris, pelanggan, dan transaksi yang dibangun dengan Laravel 11.

## Fitur Utama

### 1. Manajemen Inventaris

-   CRUD (Create, Read, Update, Delete) barang inventaris
-   Tracking stok real-time
-   Kategori barang
-   Harga beli dan harga jual
-   Status barang (aktif/tidak aktif)
-   Alert stok rendah
-   Supplier tracking

### 2. Manajemen Pelanggan

-   CRUD data pelanggan
-   Generate kode pelanggan otomatis
-   Profil lengkap pelanggan
-   Riwayat transaksi per pelanggan
-   Status pelanggan

### 3. Manajemen Transaksi

-   Pembuatan transaksi penjualan
-   Multiple items per transaksi
-   Kalkulasi otomatis (subtotal, diskon, pajak)
-   Status pembayaran (pending, lunas, batal)
-   Multiple metode pembayaran
-   Print struk/invoice
-   Generate nomor transaksi otomatis

### 4. Dashboard & Laporan

-   Dashboard dengan ringkasan data
-   Laporan penjualan harian/bulanan
-   Alert stok rendah
-   Statistik transaksi

## Struktur Database

### Tabel Inventaris

-   id (PK)
-   kode_barang (unique)
-   nama_barang
-   deskripsi
-   kategori
-   stok
-   harga_beli
-   harga_jual
-   supplier
-   tanggal_masuk
-   status
-   timestamps

### Tabel Pelanggan

-   id (PK)
-   kode_pelanggan (unique)
-   nama
-   email (unique)
-   telepon
-   alamat
-   kota
-   kode_pos
-   jenis_kelamin
-   tanggal_lahir
-   status
-   timestamps

### Tabel Transaksi

-   id (PK)
-   no_transaksi (unique)
-   pelanggan_id (FK)
-   tanggal_transaksi
-   total_harga
-   diskon
-   pajak
-   total_bayar
-   status_pembayaran
-   metode_pembayaran
-   catatan
-   timestamps

### Tabel Transaksi Detail

-   id (PK)
-   transaksi_id (FK)
-   inventaris_id (FK)
-   jumlah
-   harga_satuan
-   subtotal
-   timestamps

## Instalasi

1. Clone repository

```bash
git clone <repository-url>
cd ProjectLaravel
```

2. Install dependencies

```bash
composer install
npm install
```

3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

4. Setup database (SQLite default)

```bash
touch database/database.sqlite
```

5. Run migrations dan seeder

```bash
php artisan migrate --seed
```

6. Build assets

```bash
npm run dev
# atau untuk production
npm run build
```

7. Start server

```bash
php artisan serve
```

## Login Default

-   Email: admin@inventaris.com
-   Password: password

## Routes Utama

### Dashboard

-   GET `/` - Dashboard

### Inventaris

-   GET `/inventaris` - List inventaris
-   GET `/inventaris/create` - Form tambah barang
-   POST `/inventaris` - Simpan barang baru
-   GET `/inventaris/{id}` - Detail barang
-   GET `/inventaris/{id}/edit` - Form edit barang
-   PUT `/inventaris/{id}` - Update barang
-   DELETE `/inventaris/{id}` - Hapus barang
-   GET `/inventaris/stok/rendah` - List stok rendah

### Pelanggan

-   GET `/pelanggan` - List pelanggan
-   GET `/pelanggan/create` - Form tambah pelanggan
-   POST `/pelanggan` - Simpan pelanggan baru
-   GET `/pelanggan/{id}` - Detail pelanggan
-   GET `/pelanggan/{id}/edit` - Form edit pelanggan
-   PUT `/pelanggan/{id}` - Update pelanggan
-   DELETE `/pelanggan/{id}` - Hapus pelanggan
-   GET `/pelanggan/generate/kode` - Generate kode otomatis

### Transaksi

-   GET `/transaksi` - List transaksi
-   GET `/transaksi/create` - Form transaksi baru
-   POST `/transaksi` - Simpan transaksi
-   GET `/transaksi/{id}` - Detail transaksi
-   GET `/transaksi/{id}/edit` - Edit transaksi
-   PUT `/transaksi/{id}` - Update transaksi
-   DELETE `/transaksi/{id}` - Hapus transaksi
-   GET `/transaksi/{id}/print` - Print invoice
-   GET `/transaksi/laporan/harian` - Laporan penjualan

## Teknologi

-   **Backend**: Laravel 11
-   **Frontend**: Blade Templates, Bootstrap 5, Alpine.js
-   **Database**: SQLite (default), MySQL (optional)
-   **Icons**: Font Awesome 6
-   **Styling**: Bootstrap 5 + Custom CSS

## Fitur Keamanan

-   CSRF Protection
-   Input Validation
-   XSS Protection
-   SQL Injection Prevention
-   Unique constraints pada field kritis

## Optimasi

-   Database indexing pada field yang sering dicari
-   Eager loading untuk mengurangi N+1 queries
-   Pagination untuk list data
-   Soft deletes untuk data penting
-   Transaction untuk operasi kompleks

## Kontribusi

1. Fork repository
2. Buat feature branch
3. Commit changes
4. Push ke branch
5. Buat Pull Request

## License

MIT License - silakan digunakan untuk keperluan komersial maupun non-komersial.
=======
# inventaris-app
A web-based inventory management system built with Laravel 11, designed to manage stock, customers, and daily transactions efficiently.
>>>>>>> edad4ac41f6a29e8aaa499c398b5aeab059e2421
