<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Panel super admin pabalu.id: status akun (super admin, nonaktif) dan jenis outlet yang aktif.
 * Role & hak akses tidak disimpan di sini: diatur di panel admin aplikasi masing-masing (mis. fnb.pabalu.id).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Baris hanya untuk jenis yang pernah diubah; tanpa baris = aktif.
        Schema::create('outlet_type_settings', function (Blueprint $table) {
            $table->string('type', 50)->primary();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_super_admin')->default(false)->after('password');
            $table->timestamp('deactivated_at')->nullable()->after('is_super_admin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_super_admin', 'deactivated_at']);
        });

        Schema::dropIfExists('outlet_type_settings');
    }
};
