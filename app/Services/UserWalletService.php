<?php

namespace App\Services;

use App\Models\UserWallet;

class UserWalletService
{
    protected $model;

    public function __construct(UserWallet $model)
    {
        $this->model = $model;
    }

    public function all(array $with = [])
    {
        return $this->model->with($with)->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $item = $this->find($id);
        if (!$item) return null;
        $item->update($data);
        return $item;
    }

    public function delete($id)
    {
        $item = $this->find($id);
        if (!$item) return false;
        return $item->delete();
    }
}
