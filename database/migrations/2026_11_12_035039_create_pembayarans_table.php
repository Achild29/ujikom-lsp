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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['Belum Lunas', 'Sudah Lunas'])->default('Belum Lunas');
            $table->string('nisn', 10);
            $table->foreign('nisn')->references('nisn')->on('siswas')->onDelete('cascade');
            $table->date('tanggal_bayar')->nullable();
            $table->date('tanggal_terakhir_bayar')->nullable();
            $table->date('batas_pembayaran')->nullable();
            $table->string('id_spp', 40);
            $table->foreign('id_spp')->references('id_spp')->on('siswas')->onDelete('cascade');
            $table->bigInteger('nominal_bayar')->unsigned();
            $table->bigInteger('jumlah_bayar')->unsigned();
            $table->bigInteger('kembalian');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
