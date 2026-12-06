<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bhp_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bhp_item_id')->constrained('bhp_items')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->integer('jumlah');
            $table->date('tanggal');
            $table->string('pemasok')->nullable();
            $table->enum('sumber_dana', ['BOS Reguler', 'APBD', 'Lainnya'])->nullable();
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->decimal('total_harga', 15, 2)->nullable();
            $table->string('foto_nota')->nullable();
            $table->string('penerima')->nullable();
            $table->text('keperluan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tipe', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bhp_transactions');
    }
};

