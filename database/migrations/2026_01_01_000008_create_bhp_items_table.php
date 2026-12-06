<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bhp_items', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 30)->unique();
            $table->string('nama_barang');
            $table->enum('kategori', ['ATK', 'Kebersihan', 'Lab', 'UKS'])->default('ATK');
            $table->string('satuan', 30);
            $table->string('lokasi_penyimpanan')->nullable();
            $table->integer('stok_saat_ini')->default(0);
            $table->integer('stok_minimum')->default(5);
            $table->timestamps();
            $table->softDeletes();

            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bhp_items');
    }
};

