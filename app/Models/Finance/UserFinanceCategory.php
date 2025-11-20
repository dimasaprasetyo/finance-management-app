<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFinanceCategory extends Model
{
    protected $table = 'user_finance_categories';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'finance_categories_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function financeCategory()
    {
        return $this->belongsTo(FinanceCategory::class, 'finance_categories_id');
    }
}
