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
        Schema::create('siswas', function (Blueprint $table) {
            $table->string('nisn', 10)->primary();
            $table->string('nis', 8)->unique();
            $table->string('nama', 50)->index();
            $table->foreignId('id_kelas')->constrained('kelas')->onDelete('cascade');
            $table->string('nama_kelas', 10);
            $table->foreign('nama_kelas')->references('nama_kelas')->on('kelas')->onDelete('cascade');
            $table->string('alamat', 100);
            $table->string('no_telp', 15)->index();
            $table->string('id_spp', 40)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
