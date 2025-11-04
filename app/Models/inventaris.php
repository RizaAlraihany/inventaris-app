<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'deskripsi',
        'kategori',
        'stok',
        'harga_beli',
        'harga_jual',
        'supplier',
        'tanggal_masuk',
        'status'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2'
    ];

    // Relasi dengan transaksi detail
    public function transaksiDetails()
    {
        return $this->hasMany(TransaksiDetail::class, 'inventaris_id');
    }

    // Scope untuk barang aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk barang dengan stok tersedia
    public function scopeStokTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }

    // Method untuk mengurangi stok
    public function kurangiStok($jumlah)
    {
        if ($this->stok >= $jumlah) {
            $this->decrement('stok', $jumlah);
            return true;
        }
        return false;
    }

    // Method untuk menambah stok
    public function tambahStok($jumlah)
    {
        $this->increment('stok', $jumlah);
    }
}