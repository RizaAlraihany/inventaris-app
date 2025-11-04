<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->onDelete('cascade');
            $table->date('tanggal_transaksi');
            $table->decimal('total_harga', 15, 2);
            $table->decimal('diskon', 8, 2)->default(0);
            $table->decimal('pajak', 8, 2)->default(0);
            $table->decimal('total_bayar', 15, 2);
            $table->enum('status_pembayaran', ['pending', 'lunas', 'batal'])->default('pending');
            $table->enum('metode_pembayaran', ['cash', 'transfer', 'kartu_kredit', 'kartu_debit']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
};
