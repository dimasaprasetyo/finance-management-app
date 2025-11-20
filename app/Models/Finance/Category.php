<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceCategory extends Model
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
