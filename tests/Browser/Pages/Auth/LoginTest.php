<?php

namespace Tests\Browser\Pages\Auth;

use App\Models\Auth\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LoginTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('passport:keys --force');

        $this->artisan('passport:client --personal --name="DuskTest');
    }

    public function test_basic_login()
    {
        $user = User::factory()->create([
            'email' => 'masteradmin@gmail.com',
            'password' => bcrypt('masteradmin'),
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                ->waitFor('#email', 10)
                ->type('#email', $user->email)
                ->type('#password', 'masteradmin')
                ->press('Login')

                ->waitForLocation('/home', 10)

                ->assertPathIs('/home');
        });
    }
}
