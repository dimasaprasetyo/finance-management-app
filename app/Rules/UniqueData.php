<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UniqueData implements ValidationRule
{
    protected $identifier;

    protected $table;

    protected $column;

    public function __construct($table, $column, $identifier = null)
    {
        if ($table instanceof Model) {
            $this->table = $table->getTable();
        } else {
            $this->table = $table;
        }

        $this->column = $column;
        $this->identifier = $identifier;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = DB::table($this->table)
            ->where($this->column, $value)
            ->where('deleted_at', null);

        $query->when($this->identifier, function ($q) {
            if (Str::isUuid($this->identifier)) {
                $q->where('uuid', '!=', $this->identifier);
            } else {
                $q->where('id', '!=', $this->identifier);
            }
        });

        if ($query->exists()) {
            $fail("The $attribute has already been taken.");
        }
    }
}
