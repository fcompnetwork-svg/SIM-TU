<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('incoming_letters', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_agenda', 50)->unique();
            $table->string('nomor_surat', 100);
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima');
            $table->string('pengirim');
            $table->string('perihal');
            $table->foreignId('classification_id')->constrained('letter_classifications')->restrictOnDelete();
            $table->enum('sifat', ['Biasa', 'Penting', 'Rahasia'])->default('Biasa');
            $table->string('file_path')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('tanggal_diterima');
            $table->index('sifat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incoming_letters');
    }
};

