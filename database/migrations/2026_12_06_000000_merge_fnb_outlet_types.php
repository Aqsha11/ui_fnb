<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Warung Makan & Kafe digabung menjadi satu jenis "fnb" (di fnb.pabalu.id keduanya sama), dan outlet
 * F&B menyimpan isian dasar yang sama dengan form outlet fnb: jam buka-tutup, jenis layanan, pakai meja.
 */
return new class extends Migration
{
    private const OLD = ['warung-makan', 'kafe-coffee-shop'];

    public function up(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->time('opens_at')->nullable()->after('capacity');
            $table->time('closes_at')->nullable()->after('opens_at');
            $table->json('service_types')->nullable()->after('closes_at');
            $table->boolean('tables_enabled')->default(false)->after('service_types');
        });

        DB::table('outlets')->whereIn('type', self::OLD)->where('capacity', '>', 0)->update(['tables_enabled' => true]);
        DB::table('outlets')->whereIn('type', self::OLD)->update([
            'type' => 'fnb',
            'capacity' => null,
            'service_types' => json_encode(['dine_in', 'takeaway']),
        ]);
        DB::table('users')->whereIn('business_type', self::OLD)->update(['business_type' => 'fnb']);

        // Status aktif ikut jenis baru: aktif bila salah satu jenis lama aktif.
        $settings = DB::table('outlet_type_settings')->whereIn('type', self::OLD)->pluck('is_active');
        DB::table('outlet_type_settings')->whereIn('type', self::OLD)->delete();
        if ($settings->count() === count(self::OLD) && ! $settings->contains(fn ($active) => (bool) $active)) {
            DB::table('outlet_type_settings')->insert(['type' => 'fnb', 'is_active' => false, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('outlets')->where('type', 'fnb')->update(['type' => 'warung-makan']);
        DB::table('users')->where('business_type', 'fnb')->update(['business_type' => 'warung-makan']);
        DB::table('outlet_type_settings')->where('type', 'fnb')->delete();

        Schema::table('outlets', function (Blueprint $table) {
            $table->dropColumn(['opens_at', 'closes_at', 'service_types', 'tables_enabled']);
        });
    }
};
