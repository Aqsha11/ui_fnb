<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->text('avatar')->nullable()->after('google_id');
            $table->string('business_name')->nullable()->after('avatar');
            $table->string('business_type', 50)->nullable()->after('business_name');
            $table->string('phone', 20)->nullable()->after('business_type');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['google_id', 'avatar', 'business_name', 'business_type', 'phone']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
