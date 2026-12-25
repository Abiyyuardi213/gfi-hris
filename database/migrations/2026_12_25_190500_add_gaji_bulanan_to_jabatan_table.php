<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jabatan', function (Blueprint $table) {
            $table->enum('tipe_gaji', ['harian', 'bulanan'])->default('harian')->after('nama_jabatan');
            $table->decimal('gaji_per_bulan', 15, 2)->default(0)->after('gaji_per_hari');
        });
    }

    public function down(): void
    {
        Schema::table('jabatan', function (Blueprint $table) {
            $table->dropColumn(['tipe_gaji', 'gaji_per_bulan']);
        });
    }
};
