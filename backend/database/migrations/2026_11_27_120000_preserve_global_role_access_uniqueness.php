<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['pgsql', 'sqlite'], true)) {
            throw new RuntimeException(__('production.role_access_database_unsupported'));
        }

        if (Schema::hasColumn('role_capabilities', 'tenant_id')) {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS role_capabilities_global_unique ON role_capabilities (role, capability) WHERE tenant_id IS NULL');
        }

        if (Schema::hasColumn('role_menu_acl', 'tenant_id')) {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS role_menu_acl_global_unique ON role_menu_acl (role, menu_key) WHERE tenant_id IS NULL');
        }
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS role_capabilities_global_unique');
        DB::statement('DROP INDEX IF EXISTS role_menu_acl_global_unique');
    }
};
