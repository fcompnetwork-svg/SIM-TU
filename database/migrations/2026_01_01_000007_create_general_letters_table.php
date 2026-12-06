<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('general_letters', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat', 100)->unique();
            $table->enum('jenis_surat', ['Surat Keterangan', 'Surat Edaran', 'Surat Pengantar', 'Surat Tugas', 'Lainnya'])->default('Surat Keterangan');
            $table->foreignId('classification_id')->constrained('letter_classifications')->restrictOnDelete();
            $table->date('tanggal_surat');
            $table->string('pihak_terkait');
            $table->string('perihal');
            $table->text('isi_surat');
            $table->string('file_path')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['jenis_surat', 'tanggal_surat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('general_letters');
    }
};

