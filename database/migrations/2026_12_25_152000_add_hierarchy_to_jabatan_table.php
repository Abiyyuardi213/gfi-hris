<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jabatan', function (Blueprint $table) {
            $table->uuid('parent_id')->nullable()->after('divisi_id');
            $table->unsignedSmallInteger('level_urutan')->nullable()->after('parent_id');
        });
    }

    public function down(): void
    {
        Schema::table('jabatan', function (Blueprint $table) {
            $table->dropColumn(['parent_id', 'level_urutan']);
        });
    }
};
