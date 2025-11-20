<?php

namespace App\Rules;

use App\Models\Auth\User;
use App\Models\BaseModel;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IsMember implements ValidationRule
{
    protected $table, $identifier;

    public function __construct($identifier)
    {
        $this->table = new User;
        $this->identifier = $identifier;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if(Str::isUuid($this->identifier)) {
            $filter = $this->table->where('uuid', $this->identifier);
        }else {
            $filter = $this->table->where('id', $this->identifier);
        }

        $data = $filter->first();

        if(!$data)
            $fail('User not found.');
        
        if($data->role->code != 'member')
            $fail('This user is not a member.');
    }
}
