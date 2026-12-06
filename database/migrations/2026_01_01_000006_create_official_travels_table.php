<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('official_travels', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sppd', 80)->unique();
            $table->string('nomor_surat_tugas', 80)->nullable();
            $table->string('pegawai_nama');
            $table->string('pegawai_nip', 30)->nullable();
            $table->string('jabatan', 120);
            $table->text('maksud_perjalanan');
            $table->string('tempat_berangkat', 120)->default('SMP Negeri 1 Sampang');
            $table->string('tempat_tujuan');
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');
            $table->unsignedInteger('lama_hari')->default(1);
            $table->string('alat_angkut', 100)->default('Kendaraan Pribadi / Umum');
            $table->enum('sumber_dana', ['BOS Reguler', 'APBD', 'Swadaya', 'Lainnya'])->default('BOS Reguler');
            $table->decimal('estimasi_biaya', 15, 2)->default(0);
            $table->enum('status', ['Draft', 'Disetujui', 'Selesai'])->default('Draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->string('file_laporan_path')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'tanggal_berangkat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('official_travels');
    }
};

