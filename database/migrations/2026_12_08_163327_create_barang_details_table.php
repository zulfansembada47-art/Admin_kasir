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
        Schema::create('barang_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('barang_stok_id')->unique();
            $table->string('deskripsi');
            $table->string('foto');
            $table->string('barcode');
            $table->string('supplier');
            $table->date('tanggal_kadaluarsa');
            $table->foreign('barang_stok_id')->references('id')->on('barang_stok')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_details');
    }
};
