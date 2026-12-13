<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Outlet tidak dihapus dari dashboard, tetapi diaktifkan / dinonaktifkan (ikut ke aplikasinya, mis. fnb). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('tables_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
