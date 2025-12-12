<?php

namespace App\Http\Requests\Auth;

use App\Helpers\FormRequest\ApiFormRequst;
use Illuminate\Foundation\Http\FormRequest;

class VrefyCodeRegisterRequest extends ApiFormRequst
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => 'required|array',
            'code.*' => 'digits:1'
        ];
    }
}
