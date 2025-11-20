<?php

namespace App\Models\Auth;

use App\Models\Auth\User;
use App\Models\BaseModel;

class UserInformation extends BaseModel
{
    protected $table = 'auth_user_informations';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'password',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
