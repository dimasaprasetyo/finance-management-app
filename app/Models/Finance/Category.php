<?php

namespace App\Models\Finance;

use App\Models\Auth\User;
use App\Models\BaseModel;
use App\Models\Transaction;

class Category extends BaseModel
{
    protected $table = 'finance_categories';

    protected $fillable = [
        'name',
        'code',
        'type',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_finance_categories', 'finance_categories_id', 'user_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'finance_categories_id');
    }
}
