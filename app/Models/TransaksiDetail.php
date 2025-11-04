<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiDetail extends Model
{
    use HasFactory;

    // Nama table optional — biarkan jika mengikuti konvensi "transaksi_details"
    protected $table = 'transaksi_details';

    protected $fillable = [
        'transaksi_id',
        'inventaris_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    /**
     * Relasi ke Transaksi (parent)
     */
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    /**
     * Relasi ke Inventaris (barang)
     * Blade kamu menggunakan ->inventaris sehingga nama relasi harus 'inventaris'
     */
    public function inventaris()
    {
        return $this->belongsTo(Inventaris::class);
    }

    /**
     * Jika ingin otomatis mengisi subtotal saat create (jumlah * harga_satuan)
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (is_null($model->subtotal) && isset($model->jumlah, $model->harga_satuan)) {
                $model->subtotal = $model->jumlah * $model->harga_satuan;
            }
        });
    }
}
