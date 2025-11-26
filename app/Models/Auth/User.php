<?php

namespace App\Models\Auth;

use App\Models\FinanceCategory;
use App\Models\Transaction;
use App\Models\UserWallet;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Database\Factories\UserFactory;

class User extends Authenticatable
{
  use HasFactory, Notifiable, HasApiTokens, CanResetPassword, HasApiTokens;

  protected $table = 'auth_users';
  protected $guarded = ['id'];

  public $timestamps = false;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'email',
    'password',
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var array<int, string>
   */
  protected $hidden = [
    'id',
    'is_active',
    'created_by',
    'updated_by',
    'deleted_by',
    'created_at',
    'updated_at',
    'deleted_at'
  ];

  /**
   * Get the attributes that should be cast.
   *
   * @return array<string, string>
   */
  protected function casts(): array
  {
    return [
      'email_verified_at' => 'datetime',
      'password' => 'hashed',
    ];
  }

  public function roles()
  {
    return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
  }

  public function userInformation()
  {
    return $this->hasOne(UserInformation::class, 'user_id', 'id');
  }

  public function wallets()
  {
    return $this->hasMany(UserWallet::class, 'user_id', 'id');
  }

  public function transactions()
  {
    return $this->hasMany(Transaction::class, 'user_id', 'id');
  }

  public function financeCategories()
  {
    return $this->belongsToMany(FinanceCategory::class, 'user_finance_categories', 'user_id', 'finance_categories_id');
  }

  // protected static function newFactory()
  // {
  //   return UserFactory::new();
  // }
}
