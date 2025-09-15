<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('alat_olahragas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang');
            $table->enum('status_barang', ['tersedia','dipinjam','rusak'])->default('tersedia');
            $table->string('gambar_barang')->nullable();
            $table->unsignedInteger('jumlah_barang')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('alat_olahragas');
    }
};
