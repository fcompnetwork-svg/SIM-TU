<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 100);
            $table->enum('kategori', ['Wali Murid', 'Dinas Pendidikan', 'Mitra/Vendor', 'Umum'])->default('Umum');
            $table->string('instansi_alamat', 150);
            $table->string('no_hp', 25);
            $table->string('pihak_dituju', 150);
            $table->text('keperluan');
            $table->string('foto_path')->nullable();
            $table->string('ttd_path')->nullable();
            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();
            $table->foreignId('checked_out_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('check_in');
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};

