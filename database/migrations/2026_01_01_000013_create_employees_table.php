<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nip', 40)->nullable();
            $table->string('pangkat_golongan', 80)->nullable();
            $table->string('jabatan', 150);
            $table->enum('peran', ['guru', 'staf', 'pimpinan'])->default('guru');
            $table->enum('status_kepegawaian', ['PNS', 'PPPK', 'Honorer', 'GTT', 'PTT'])->default('PNS');
            $table->string('tempat_lahir', 80)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('no_hp', 25)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['peran', 'status_kepegawaian']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};

