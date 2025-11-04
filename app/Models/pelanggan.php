<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';

    protected $fillable = [
        'kode_pelanggan',
        'nama',
        'email',
        'telepon',
        'alamat',
        'kota',
        'kode_pos',
        'jenis_kelamin',
        'tanggal_lahir',
        'status'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date'
    ];

    // Relasi dengan transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'pelanggan_id');
    }

    // Scope untuk pelanggan aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Method untuk mendapatkan total transaksi
    public function getTotalTransaksiAttribute()
    {
        return $this->transaksis()->where('status_pembayaran', 'lunas')->sum('total_bayar');
    }

    // Method untuk mendapatkan jumlah transaksi
    public function getJumlahTransaksiAttribute()
    {
        return $this->transaksis()->count();
    }
}
