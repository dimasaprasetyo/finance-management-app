<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterAuthFeatService extends AppServiceProvider
{
    public function register(): void
    {
        // Login, User Session Information, Logout
        $this->registerService('LoginService', \App\Services\Auth\LoginService::class);
        $this->registerService('GetUserSessionInformationService', \App\Services\Auth\GetUserSessionInformationService::class);
        $this->registerService('LogoutService', \App\Services\Auth\LogoutService::class);

        // User
        $this->registerService('StoreUserService', \App\Services\Auth\User\StoreUserService::class);
        $this->registerService('GetUserService', \App\Services\Auth\User\GetUserService::class);
        $this->registerService('CreateUserService', \App\Services\Auth\User\CreateUserService::class);

        // User Information
        $this->registerService('StoreUserInformationService', \App\Services\Auth\UserInformation\StoreUserInformationService::class);

        // Role
        $this->registerService('StoreRoleService', \App\Services\Auth\Role\StoreRoleService::class);
        $this->registerService('GetRoleService', \App\Services\Auth\Role\GetRoleService::class);
    }
}
