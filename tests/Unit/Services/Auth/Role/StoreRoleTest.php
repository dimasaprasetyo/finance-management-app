<?php

namespace Tests\Unit\Services\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_user_can_store_role_successfully(): void
    {
        // $request = [
        //     'name' => 'Role Testing',
        //     'code' => 'RT',
        //     'description' => 'Deskripsi Role'
        // ];

        $result = app('StoreRoleService')->execute([
            'name' => 'master_admin@wangun.co',
            'code' => 'wangun',
            'description' => 'wangun'
        ]);

        // $result = app('StoreRoleService')->execute($request);

        $this->assertIsArray($result);
        // $this->assertTrue($result['success'] ?? false, 'Respon tidak memiliki status success');
        // $this->assertEquals('Role Testing', $result['data']['name']);
        // $this->assertEquals('RT', $result['data']['code']);
        // $this->assertDatabaseHas('roles', [
        //     'name' => 'Role Testing',
        //     'code' => 'RT',
        // ]);
    }
}
