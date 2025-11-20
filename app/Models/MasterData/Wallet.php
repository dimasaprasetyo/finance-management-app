<?php

namespace App\Models\MasterData;

use App\Models\BaseModel;
use App\Models\UserWallet;

class Wallet extends BaseModel
{
    protected $table = 'md_wallets';

    public function userWallets()
    {
        return $this->hasMany(UserWallet::class, 'wallets_id');
    }
}
