<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('permissions') || ! Schema::hasTable('permission_role')) {
            return;
        }

        $now = now();
        DB::table('permissions')->updateOrInsert(
            ['slug' => 'agreement-bills.view'],
            [
                'name' => 'View Owner Agreement Bills',
                'module' => 'agreements',
                'status' => 'active',
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $billPermissionId = DB::table('permissions')->where('slug', 'agreement-bills.view')->value('id');
        $agreementPermissionId = DB::table('permissions')->where('slug', 'agreements.view')->value('id');

        if (! $agreementPermissionId || ! $billPermissionId) {
            return;
        }

        $grantedRoleIds = DB::table('permission_role')
            ->where('permission_id', $agreementPermissionId)
            ->pluck('role_id');

        DB::table('permission_role')->insertOrIgnore($grantedRoleIds->map(fn ($roleId) => [
            'permission_id' => $billPermissionId,
            'role_id' => $roleId,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all());
    }

    public function down(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $permissionId = DB::table('permissions')->where('slug', 'agreement-bills.view')->value('id');
        if (! $permissionId) {
            return;
        }

        DB::table('permission_role')->where('permission_id', $permissionId)->delete();
        DB::table('permissions')->where('id', $permissionId)->delete();
    }
};