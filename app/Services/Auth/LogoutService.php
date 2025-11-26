<?php

namespace App\Services\Auth;

use App\Models\Auth\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LogoutService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        if (Auth::check()) {
            Auth::user()->token()->revoke();
            $this->results['message'] = "Successfully logged out";
        } else {
            throw new \Exception('Unauthorized request', 401);
        }
    }
}
