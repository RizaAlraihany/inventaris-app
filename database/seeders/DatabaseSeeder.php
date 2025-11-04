<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inventaris;
use App\Models\Pelanggan;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@inventaris.com',
        ]);

        // Create sample data
        Inventaris::create([
            'kode_barang' => 'BRG001',
            'nama_barang' => 'Laptop ASUS VivoBook',
            'deskripsi' => 'Laptop untuk kebutuhan kantor dan gaming ringan',
            'kategori' => 'Elektronik',
            'stok' => 15,
            'harga_beli' => 6500000,
            'harga_jual' => 7500000,
            'supplier' => 'PT. Elektronik Nusantara',
            'tanggal_masuk' => '2024-01-15',
            'status' => 'aktif'
        ]);

        Inventaris::create([
            'kode_barang' => 'BRG002',
            'nama_barang' => 'Mouse Wireless Logitech',
            'deskripsi' => 'Mouse wireless untuk keperluan kantor',
            'kategori' => 'Elektronik',
            'stok' => 25,
            'harga_beli' => 125000,
            'harga_jual' => 175000,
            'supplier' => 'CV. Komputer Mandiri',
            'tanggal_masuk' => '2024-01-20',
            'status' => 'aktif'
        ]);

        Inventaris::create([
            'kode_barang' => 'BRG003',
            'nama_barang' => 'Keyboard Mechanical',
            'deskripsi' => 'Keyboard mechanical dengan backlight RGB',
            'kategori' => 'Elektronik',
            'stok' => 8,
            'harga_beli' => 450000,
            'harga_jual' => 650000,
            'supplier' => 'PT. Gaming Gear Indonesia',
            'tanggal_masuk' => '2024-02-01',
            'status' => 'aktif'
        ]);

        Inventaris::create([
            'kode_barang' => 'BRG004',
            'nama_barang' => 'Monitor LED 24 inch',
            'deskripsi' => 'Monitor LED Full HD untuk keperluan kerja',
            'kategori' => 'Elektronik',
            'stok' => 5,
            'harga_beli' => 1200000,
            'harga_jual' => 1500000,
            'supplier' => 'PT. Display Technology',
            'tanggal_masuk' => '2024-02-10',
            'status' => 'aktif'
        ]);

        Inventaris::create([
            'kode_barang' => 'BRG005',
            'nama_barang' => 'Printer Inkjet Canon',
            'deskripsi' => 'Printer inkjet untuk kebutuhan rumah dan kantor',
            'kategori' => 'Elektronik',
            'stok' => 3,
            'harga_beli' => 800000,
            'harga_jual' => 1100000,
            'supplier' => 'CV. Office Equipment',
            'tanggal_masuk' => '2024-02-15',
            'status' => 'aktif'
        ]);

        // Sample customers
        Pelanggan::create([
            'kode_pelanggan' => 'PLG0001',
            'nama' => 'Budi Santoso',
            'email' => 'budi.santoso@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 123',
            'kota' => 'Jakarta',
            'kode_pos' => '10210',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1985-03-15',
            'status' => 'aktif'
        ]);

        Pelanggan::create([
            'kode_pelanggan' => 'PLG0002',
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@email.com',
            'telepon' => '081298765432',
            'alamat' => 'Jl. Thamrin No. 456',
            'kota' => 'Jakarta',
            'kode_pos' => '10230',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '1990-07-22',
            'status' => 'aktif'
        ]);

        Pelanggan::create([
            'kode_pelanggan' => 'PLG0003',
            'nama' => 'Ahmad Fauzan',
            'email' => 'ahmad.fauzan@email.com',
            'telepon' => '081387654321',
            'alamat' => 'Jl. Gatot Subroto No. 789',
            'kota' => 'Bandung',
            'kode_pos' => '40123',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1988-11-10',
            'status' => 'aktif'
        ]);

        Pelanggan::create([
            'kode_pelanggan' => 'PLG0004',
            'nama' => 'Maya Sari',
            'email' => 'maya.sari@email.com',
            'telepon' => '081456789123',
            'alamat' => 'Jl. Diponegoro No. 321',
            'kota' => 'Surabaya',
            'kode_pos' => '60231',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '1992-05-18',
            'status' => 'aktif'
        ]);

        Pelanggan::create([
            'kode_pelanggan' => 'PLG0005',
            'nama' => 'Roni Wijaya',
            'email' => 'roni.wijaya@email.com',
            'telepon' => '081543216789',
            'alamat' => 'Jl. Ahmad Yani No. 654',
            'kota' => 'Yogyakarta',
            'kode_pos' => '55161',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '1987-09-25',
            'status' => 'aktif'
        ]);
    }
}
