![Laravel](https://img.shields.io/badge/Laravel-11.x-red)
![License: MIT](https://img.shields.io/badge/License-MIT-green)
![Status](https://img.shields.io/badge/Status-Active-blue)
![Contributions welcome](https://img.shields.io/badge/Contributions-Welcome-orange)

# 💾 Sistem Inventaris Laravel

Sistem manajemen inventaris, pelanggan, dan transaksi berbasis web yang dibangun dengan **Laravel 11**.
Dirancang untuk membantu pengelolaan stok barang, pelanggan, serta transaksi penjualan secara efisien dan akurat.

---

## 🌐 Demo Langsung

Kamu bisa mencoba aplikasi ini langsung melalui tautan berikut:
---

👉 **[Live Demo – Inventaris App](https://RizaAlraihany.github.io/inventaris-app)**

## ✨ Fitur Utama

### 🗃️ 1. Manajemen Inventaris

-   CRUD (Create, Read, Update, Delete) barang inventaris
-   Tracking stok real-time
-   Kategori & supplier barang
-   Harga beli dan harga jual
-   Status barang (aktif / tidak aktif)
-   Alert stok rendah

### 👥 2. Manajemen Pelanggan

-   CRUD data pelanggan
-   Generate kode pelanggan otomatis
-   Riwayat transaksi per pelanggan
-   Status pelanggan aktif / nonaktif

### 💰 3. Manajemen Transaksi

-   Pembuatan transaksi penjualan dengan multiple items
-   Kalkulasi otomatis (subtotal, diskon, pajak, total)
-   Status pembayaran (pending, lunas, batal)
-   Multiple metode pembayaran
-   Print struk / invoice
-   Generate nomor transaksi otomatis

### 📊 4. Dashboard & Laporan

-   Dashboard interaktif dengan ringkasan data
-   Laporan penjualan harian / bulanan
-   Statistik transaksi
-   Alert stok rendah

---

## 🧩 Struktur Database

### 🏷️ Tabel Inventaris

| Field         | Keterangan           |
| ------------- | -------------------- |
| id (PK)       | ID unik              |
| kode_barang   | Kode unik barang     |
| nama_barang   | Nama barang          |
| deskripsi     | Deskripsi barang     |
| kategori      | Kategori barang      |
| stok          | Jumlah stok          |
| harga_beli    | Harga beli           |
| harga_jual    | Harga jual           |
| supplier      | Nama supplier        |
| tanggal_masuk | Tanggal masuk barang |
| status        | Aktif / Nonaktif     |
| timestamps    | Otomatis Laravel     |

### 👤 Tabel Pelanggan

| Field          | Keterangan          |
| -------------- | ------------------- |
| id (PK)        | ID unik             |
| kode_pelanggan | Kode unik pelanggan |
| nama           | Nama lengkap        |
| email          | Email pelanggan     |
| telepon        | Nomor telepon       |
| alamat         | Alamat lengkap      |
| kota           | Kota                |
| kode_pos       | Kode pos            |
| jenis_kelamin  | L/P                 |
| tanggal_lahir  | Opsional            |
| status         | Aktif / Nonaktif    |
| timestamps     | Otomatis Laravel    |

### 💳 Tabel Transaksi

| Field             | Keterangan                 |
| ----------------- | -------------------------- |
| id (PK)           | ID unik                    |
| no_transaksi      | Nomor transaksi            |
| pelanggan_id (FK) | Relasi ke pelanggan        |
| tanggal_transaksi | Waktu transaksi            |
| total_harga       | Total harga                |
| diskon            | Diskon (%)                 |
| pajak             | Pajak (%)                  |
| total_bayar       | Total bayar akhir          |
| status_pembayaran | Pending / Lunas / Batal    |
| metode_pembayaran | Cash / Transfer / E-Wallet |
| catatan           | Opsional                   |
| timestamps        | Otomatis Laravel           |

### 📦 Tabel Transaksi Detail

| Field              | Keterangan          |
| ------------------ | ------------------- |
| id (PK)            | ID unik             |
| transaksi_id (FK)  | Relasi ke transaksi |
| inventaris_id (FK) | Relasi ke barang    |
| jumlah             | Jumlah item         |
| harga_satuan       | Harga per item      |
| subtotal           | Total harga item    |
| timestamps         | Otomatis Laravel    |

---

## ⚙️ Instalasi

1. **Clone repository**

```bash
git clone https://github.com/RizaAlraihany/inventaris-app.git
cd inventaris-app
```

2. **Install dependencies**

```bash
composer install
npm install
```

3. **Setup environment**

```bash
cp .env.example .env
php artisan key:generate
```

4. **Setup database (SQLite default)**

```bash
touch database/database.sqlite
```

5. **Jalankan migrasi & seeder**

```bash
php artisan migrate --seed
```

6. **Build assets**

```bash
npm run dev
# atau untuk production
npm run build
```

7. **Jalankan server**

```bash
php artisan serve
```

---

## 🔑 Login Default

| Email                                               | Password |
| --------------------------------------------------- | -------- |
| [admin@inventaris.com](mailto:admin@inventaris.com) | password |

---

## 🖯️ Routes Utama

### 📊 Dashboard

-   `GET /` – Dashboard utama

### 📦 Inventaris

-   `GET /inventaris` – List inventaris
-   `GET /inventaris/create` – Tambah barang
-   `POST /inventaris` – Simpan barang
-   `GET /inventaris/{id}` – Detail barang
-   `GET /inventaris/{id}/edit` – Edit barang
-   `PUT /inventaris/{id}` – Update barang
-   `DELETE /inventaris/{id}` – Hapus barang
-   `GET /inventaris/stok/rendah` – Alert stok rendah

### 👥 Pelanggan

-   `GET /pelanggan` – List pelanggan
-   `GET /pelanggan/create` – Tambah pelanggan
-   `POST /pelanggan` – Simpan pelanggan
-   `GET /pelanggan/{id}` – Detail pelanggan
-   `GET /pelanggan/{id}/edit` – Edit pelanggan
-   `PUT /pelanggan/{id}` – Update pelanggan
-   `DELETE /pelanggan/{id}` – Hapus pelanggan

### 💰 Transaksi

-   `GET /transaksi` – List transaksi
-   `GET /transaksi/create` – Tambah transaksi
-   `POST /transaksi` – Simpan transaksi
-   `GET /transaksi/{id}` – Detail transaksi
-   `GET /transaksi/{id}/edit` – Edit transaksi
-   `PUT /transaksi/{id}` – Update transaksi
-   `DELETE /transaksi/{id}` – Hapus transaksi
-   `GET /transaksi/{id}/print` – Print invoice
-   `GET /transaksi/laporan/harian` – Laporan harian

---

## 🧪 Teknologi yang Digunakan

| Komponen     | Teknologi                     |
| ------------ | ----------------------------- |
| **Backend**  | Laravel 11                    |
| **Frontend** | Blade, Bootstrap 5, Alpine.js |
| **Database** | SQLite (default) / MySQL      |
| **Icons**    | Font Awesome 6                |
| **Styling**  | Bootstrap + Custom CSS        |

---

## 🔒 Keamanan

-   CSRF Protection
-   Input Validation
-   XSS Protection
-   SQL Injection Prevention
-   Unique constraints pada field penting

---

## 🚀 Optimasi

-   Indexing database untuk pencarian cepat
-   Eager loading untuk efisiensi query
-   Pagination pada data list
-   Soft deletes pada data penting
-   Transaction untuk operasi kompleks

---

## 📸 Preview Tampilan

| Dashboard                             | Data Inventaris                         | Form Transaksi                        |
| ------------------------------------- | --------------------------------------- | ------------------------------------- |
| ![Dashboard](./preview/dashboard.png) | ![Inventaris](./preview/inventaris.png) | ![Transaksi](./preview/transaksi.png) |



---

## 🗁 Struktur Folder

```
inventaris-app/
├── app/
│   ├── Http/Controllers/
│   ├── Models/
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   └── css/
├── routes/
│   └── web.php
├── public/
└── README.md
```

---

## 🧬 Rencana Pengembangan Berikutnya

-   [ ] Export laporan ke Excel / PDF
-   [ ] Multi-role authentication (Admin / Kasir / Owner)
-   [ ] Integrasi API untuk mobile app
-   [ ] Notifikasi email stok rendah
-   [ ] Dark mode UI

---

## 👨‍💻 Pengembang

**Dibuat oleh:** [Riza Alraihany](https://github.com/RizaAlraihany)
📧 Terbuka untuk kolaborasi & pengembangan fitur baru.

---

## 🦦 License

MIT License – silakan digunakan untuk keperluan komersial maupun non-komersial.

---

> “Kelola inventaris dengan efisien — data akurat, bisnis lancar.” 💼
