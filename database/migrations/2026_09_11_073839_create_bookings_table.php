<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lapangan_id')->constrained('lapangans'); // Menyambungkan ke tabel lapangan
        $table->string('nama_pemesan');
        $table->string('no_wa');
        $table->text('alamat');
        $table->dateTime('jadwal_main'); // Tanggal dan jam main
        $table->integer('durasi_jam'); // Berapa jam
        $table->integer('total_harga'); 
        $table->integer('dp_dibayar'); // Harga 50%
        $table->integer('sisa_tagihan'); // Sisa pelunasan
        $table->enum('status_pembayaran', ['Belum Bayar', 'DP Lunas', 'Lunas Sepenuhnya'])->default('Belum Bayar');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
