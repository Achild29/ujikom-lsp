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
        Schema::create('cek_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('nisn', 10);
            $table->foreign('nisn')->references('nisn')->on('siswas')->onDelete('cascade');
            $table->date('tanggal_terakhir_bayar')->nullable();
            $table->date('tanggal_sekarang')->nullable();
            $table->enum('status', ['Belum Lunas', 'Sudah Lunas'])->default('Belum Lunas');
            $table->integer('jumlah_bayar')->unsigned();
            $table->string('nama', 50)->index();
            $table->foreign('nama')->references('nama')->on('siswas')->onDelete('cascade');
            $table->string('no_telp', 15);
            $table->foreign('no_telp')->references('no_telp')->on('siswas')->onDelete('cascade');
            $table->string('id_spp', 40);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cek_pembayarans');
    }
};
