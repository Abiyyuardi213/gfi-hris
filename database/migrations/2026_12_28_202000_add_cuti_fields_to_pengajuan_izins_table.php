<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan_izins', function (Blueprint $table) {
            $table->foreignUuid('jenis_cuti_id')->nullable()->after('jenis_izin')->constrained('jenis_cutis')->nullOnDelete();
            $table->integer('jumlah_hari')->nullable()->after('tanggal_selesai');
            $table->string('kontak_darurat', 50)->nullable()->after('keterangan');
            $table->foreignUuid('delegasi_pegawai_id')->nullable()->after('kontak_darurat')->constrained('pegawais')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_izins', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jenis_cuti_id');
            $table->dropConstrainedForeignId('delegasi_pegawai_id');
            $table->dropColumn(['jumlah_hari', 'kontak_darurat']);
        });
    }
};
