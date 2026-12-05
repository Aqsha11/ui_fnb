<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Panel super admin: role & hak akses per jenis outlet, status jenis outlet, dan status akun.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name', 100);
            $table->string('description', 255)->nullable();
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->string('outlet_type', 50);
            $table->string('permission', 100);
            $table->unique(['role_id', 'outlet_type', 'permission']);
        });

        // Baris hanya untuk jenis yang pernah diubah; tanpa baris = aktif.
        Schema::create('outlet_type_settings', function (Blueprint $table) {
            $table->string('type', 50)->primary();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_super_admin')->default(false)->after('password');
            $table->foreignId('role_id')->nullable()->after('is_super_admin')->constrained()->nullOnDelete();
            $table->timestamp('deactivated_at')->nullable()->after('role_id');
        });

        $this->seedRoles();
    }

    private function seedRoles(): void
    {
        $now = now();
        $types = array_keys(config('outlets.types', []));
        $catalog = config('permissions.permissions', []);

        foreach (config('permissions.default_roles', []) as $slug => $role) {
            $roleId = DB::table('roles')->insertGetId([
                'slug' => $slug,
                'name' => $role['name'],
                'description' => $role['description'],
                'is_system' => $role['system'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $rows = [];
            foreach ($role['permissions'] as $permission) {
                $applies = $catalog[$permission]['types'] ?? [];
                foreach ($applies === '*' ? $types : $applies as $type) {
                    $rows[] = ['role_id' => $roleId, 'outlet_type' => $type, 'permission' => $permission];
                }
            }
            DB::table('role_permissions')->insert($rows);
        }

        // Akun yang sudah ada adalah pemilik usaha.
        DB::table('users')->update(['role_id' => DB::table('roles')->where('slug', 'owner')->value('id')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['is_super_admin', 'deactivated_at']);
        });

        Schema::dropIfExists('outlet_type_settings');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('roles');
    }
};
