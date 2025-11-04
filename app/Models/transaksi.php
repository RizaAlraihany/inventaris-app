<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';

    protected $fillable = [
        'no_transaksi',
        'pelanggan_id',
        'tanggal_transaksi',
        'total_harga',
        'diskon',
        'pajak',
        'total_bayar',
        'status_pembayaran',
        'metode_pembayaran',
        'catatan'
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'total_harga' => 'decimal:2',
        'diskon' => 'decimal:2',
        'pajak' => 'decimal:2',
        'total_bayar' => 'decimal:2'
    ];

    // Relasi dengan pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    // Relasi dengan detail transaksi
    public function details()
    {
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }

    // Method untuk generate nomor transaksi
    public static function generateNoTransaksi()
    {
        $prefix = 'TRX';
        $date = date('Ymd');
        $lastTransaction = self::whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastTransaction) {
            $lastNumber = (int) substr($lastTransaction->no_transaksi, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $date . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    // Method untuk menghitung total
    public function hitungTotal()
    {
        $subtotal = $this->details()->sum('subtotal');
        $totalSetelahDiskon = $subtotal - $this->diskon;
        $totalDenganPajak = $totalSetelahDiskon + $this->pajak;

        $this->update([
            'total_harga' => $subtotal,
            'total_bayar' => $totalDenganPajak
        ]);
    }
}
