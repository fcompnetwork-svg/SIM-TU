<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bhp_stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bhp_item_id')->constrained('bhp_items')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_opname');
            $table->integer('stok_sistem');
            $table->integer('stok_fisik');
            $table->integer('selisih');
            $table->text('catatan')->nullable();
            $table->enum('status', ['Draft', 'Divalidasi'])->default('Draft');
            $table->foreignId('validated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_opname']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bhp_stock_opnames');
    }
};

