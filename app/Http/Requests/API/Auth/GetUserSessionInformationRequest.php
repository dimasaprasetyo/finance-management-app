<?php

namespace App\Http\Requests\API\Auth;

use App\Helpers\FormRequestApi;
use App\Models\Auth\User;
use App\Rules\ExistsUuid;

class GetUserSessionInformationRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'user_uuid' => $this->user()->uuid,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_uuid' => ['required', 'uuid', new ExistsUuid(new User)],
        ];
    }
}
