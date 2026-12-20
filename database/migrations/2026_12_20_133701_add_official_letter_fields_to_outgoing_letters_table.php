<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('outgoing_letters', function (Blueprint $table) {
            $table->string('sifat', 50)->default('Biasa')->after('tanggal_surat');
            $table->string('lampiran', 100)->default('-')->after('sifat');
            $table->string('tempat_tujuan', 150)->nullable()->after('tujuan');
            $table->longText('isi_surat')->nullable()->after('ringkasan');
            $table->string('penandatangan_jabatan', 150)->default('Kepala Sekolah')->after('isi_surat');
            $table->string('penandatangan_nama', 150)->default('Drs. DIRWANTO')->after('penandatangan_jabatan');
            $table->string('penandatangan_pangkat', 150)->nullable()->default('Pembina Utama Muda')->after('penandatangan_nama');
            $table->string('penandatangan_nip', 50)->nullable()->default('196705121995121002')->after('penandatangan_pangkat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('outgoing_letters', function (Blueprint $table) {
            $table->dropColumn([
                'sifat',
                'lampiran',
                'tempat_tujuan',
                'isi_surat',
                'penandatangan_jabatan',
                'penandatangan_nama',
                'penandatangan_pangkat',
                'penandatangan_nip',
            ]);
        });
    }
};
