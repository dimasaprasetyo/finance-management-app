<?php

namespace App\Services\MasterData\Wallet;

use App\Models\MasterData\Wallet;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreWalletService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = new Wallet;

        $model->name = $dto['name'];
        $model->code = $dto['code'];
        $model->description = $dto['description'];

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = "Wallet successfully stored";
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
