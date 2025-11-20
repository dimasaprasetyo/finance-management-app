<?php

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $user = User::where('email', $dto['email'])->where('is_active', true)->first();

        if (!$user || !Hash::check($dto['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('auth/user.failed')
            ]);
        }

        if ($user->is_active != 1) {
            throw new AuthenticationException(__('auth.inactive'));
        }

        $token = $user->createToken('AccessTokenName')->accessToken;

        $data = [
            'user_uuid' => [
                'uuid' => $user->uuid
            ],
            'token' => $token
        ];

        $this->results['data'] = $data;
        $this->results['message'] = __('auth/user.success');
    }

    public function rules($dto)
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'is_admin_site' => ['nullable', 'boolean'],
        ];
    }
}
