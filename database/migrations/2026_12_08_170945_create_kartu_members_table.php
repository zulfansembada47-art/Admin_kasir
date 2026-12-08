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
        Schema::create('kartu_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelanggan_id')->unique();
            $table->string('kode_member');
            $table->integer('poin');
            $table->integer('level');
            $table->date('berlaku_sampai');
            $table->foreign('pelanggan_id')->references('id')->on('pelanggans');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kartu_members');
    }
};
