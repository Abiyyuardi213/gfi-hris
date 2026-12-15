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
        Schema::table('pegawais', function (Blueprint $table) {
            $table->unsignedSmallInteger('masa_kontrak')->nullable()->after('tanggal_masuk');
            $table->date('tanggal_kontrak_habis')->nullable()->after('masa_kontrak');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn(['masa_kontrak', 'tanggal_kontrak_habis']);
        });
    }
};
