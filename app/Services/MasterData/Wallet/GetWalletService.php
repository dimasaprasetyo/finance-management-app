<?php

namespace App\Services\MasterData\Wallet;

use App\Models\MasterData\Wallet;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetWalletService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = Wallet::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('name', 'ILIKE', '%' . $dto['search_param'] . '%')
                ->orWhere('code', 'ILIKE', '%' . $dto['search_param'] . '%')
                ->orWhere('description', 'ILIKE', '%' . $dto['search_param'] . '%');
        }

        if (isset($dto['wallet_uuid']) and $dto['wallet_uuid'] != '') {
            $model->where('uuid', $dto['wallet_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Wallet successfully fetched";
        $this->results['data'] = $data;
    }
}
