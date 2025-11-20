<?php

namespace App\Services\Auth\User;

use App\Models\Auth\User;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\Hash;

class CreateUserService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $user = app('StoreUserService')->execute([
            'email' => $dto['email'],
            'password' => $dto['password'],
            'password_confirmation' => $dto['password_confirmation'],
        ])['data'];

        app('StoreUserInformationService')->execute([
            'user_uuid' => $user->uuid,
            'name' => $dto['name'],
            'phone_number' => $dto['phone_number']
        ]);

        $this->results['data'] = $user;
        $this->results['message'] = "User successfully stored";
    }

    public function prepare($dto)
    {
        return $dto;
    }

    public function rules($dto)
    {
        return [];
    }
}
