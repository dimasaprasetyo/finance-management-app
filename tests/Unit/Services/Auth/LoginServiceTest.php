<?php

namespace Tests\Unit\Services\Auth;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

class LoginServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Artisan::call('passport:client', [
            '--personal' => true,
            '--name' => 'Test Personal Access Client'
        ]);
    }

    public function test_user_can_login_successfully(): void
    {
        $user = User::factory()->create([
            'email' => 'dimas@gmail.com',
            'password' => Hash::make('password'),
            'is_active' => true
        ]);

        $request = [
            'email' => $user->email,
            'password' => 'password'
        ];

        $result = app('LoginService')->execute($request);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('data', $result, "Hasil tidak memiliki key 'data'");
        $this->assertArrayHasKey('message', $result, "Hasil tidak memiliki key 'message'");

        $this->assertEquals(__('auth.success'), $result['message']);

        $this->assertArrayHasKey('token', $result['data']);
        $this->assertNotNull($result['data']['token'], "Token tidak boleh null");
        $this->assertArrayHasKey('user_uuid', $result['data']);

        $this->assertEquals($user->uuid, $result['data']['user_uuid']['uuid'], "UUID user tidak cocok");
    }

    public function test_user_wrong_password(): void
    {
        $user = User::factory()->create([
            'email' => 'dimas1@gmail.com',
            'password' => Hash::make('password'),
            'is_active' => true
        ]);

        $request = [
            'email' => $user->email,
            'password' => 'wrong_password'
        ];

        $result = app('LoginService')->execute($request);

        $this->assertIsArray($result, "Hasilnya seharusnya sebuah array.");

        $this->assertArrayHasKey('error', $result, "Array hasilnya tidak memiliki key 'error'.");

        $this->assertInstanceOf(
            \Illuminate\Validation\ValidationException::class,
            $result['error'],
            "Isi dari 'error' seharusnya objek ValidationException."
        );

        $errorMessages = $result['error']->validator->messages()->getMessages();

        $this->assertArrayHasKey('email', $errorMessages, "Pesan error exception tidak memiliki key 'email'.");

        $this->assertEquals(__('auth.failed'), $errorMessages['email'][0]);
    }
}
