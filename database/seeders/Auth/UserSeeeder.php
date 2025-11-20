<?php

namespace Database\Seeders\Auth;

use Illuminate\Database\Seeder;

class UserSeeeder extends Seeder
{
    public function run()
    {
        app('StoreUserService')->execute([
            'email' => 'masteradmin@gmail.com',
            'password' => 'masteradmin',
            'password_confirmation' => 'masteradmin'
        ]);
    }
}
