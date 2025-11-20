<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'user_wallet_id',
        'finance_categories_id',
        'description',
        'date',
        'amount',
        'type',
        'related_transaction_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userWallet()
    {
        return $this->belongsTo(UserWallet::class, 'user_wallet_id');
    }

    public function financeCategory()
    {
        return $this->belongsTo(FinanceCategory::class, 'finance_categories_id');
    }

    public function relatedTransaction()
    {
        return $this->belongsTo(self::class, 'related_transaction_id');
    }
}
