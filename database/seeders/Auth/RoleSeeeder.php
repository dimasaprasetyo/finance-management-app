<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;

class RoleSeeeder extends Seeder
{
    public function run()
    {
        app('StoreRoleService')->execute([
            'name' => 'Master Admin',
            'code' => 'masteradmin',
            'description' => 'Ini adalah role master admin'
        ]);
    }
}
