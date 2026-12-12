<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GlobalRoleAccessUniquenessTest extends TestCase
{
    use RefreshDatabase;

    public function test_global_rows_are_unique_and_tenants_remain_independent(): void
    {
        foreach (['role_capabilities' => 'capability', 'role_menu_acl' => 'menu_key'] as $table => $field) {
            $row = ['tenant_id' => null, 'role' => 'test_role_001', $field => 'test_access_001'];

            $this->assertSame(1, DB::table($table)->insertOrIgnore($row));
            $this->assertSame(0, DB::table($table)->insertOrIgnore($row));
            $this->assertSame(1, DB::table($table)->insertOrIgnore(array_replace($row, ['tenant_id' => 101])));
            $this->assertSame(1, DB::table($table)->insertOrIgnore(array_replace($row, ['tenant_id' => 102])));
            $this->assertSame(0, DB::table($table)->insertOrIgnore(array_replace($row, ['tenant_id' => 101])));
        }
    }
}
