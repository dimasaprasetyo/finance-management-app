<?php

namespace App\Providers\RegisterService;

use App\Providers\AppServiceProvider;

class RegisterMasterDataFeatService extends AppServiceProvider
{
    public function register(): void
    {
        // Wallet
        $this->registerService('StoreWalletService', \App\Services\MasterData\Wallet\StoreWalletService::class);
        $this->registerService('GetWalletService', \App\Services\MasterData\Wallet\GetWalletService::class);
    }
}
