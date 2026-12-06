<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bhp_requests', function (Blueprint $table) {
            $table->id();
            $table->string('kode_permintaan', 40)->unique();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('nama_pemohon', 150);
            $table->string('jabatan_pemohon', 150)->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->foreignId('bhp_item_id')->constrained('bhp_items')->cascadeOnDelete();
            $table->unsignedInteger('jumlah');
            $table->date('tanggal_dibutuhkan')->nullable();
            $table->text('keperluan');
            $table->string('status', 20)->default('Menunggu');
            $table->text('catatan_tu')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bhp_requests');
    }
};
