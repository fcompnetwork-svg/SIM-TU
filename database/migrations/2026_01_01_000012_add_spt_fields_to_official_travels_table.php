<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('official_travels', function (Blueprint $table) {
            $table->string('pangkat_gol', 80)->nullable()->after('pegawai_nip');
            $table->text('dasar_surat')->nullable()->after('nomor_surat_tugas');
            $table->string('waktu_tugas', 100)->nullable()->after('tanggal_kembali');
        });
    }

    public function down(): void
    {
        Schema::table('official_travels', function (Blueprint $table) {
            $table->dropColumn(['pangkat_gol', 'dasar_surat', 'waktu_tugas']);
        });
    }
};

