<?php

namespace App\Http\Requests\Auth;

use App\Helpers\FormRequest\ApiFormRequst;

use Illuminate\Foundation\Http\FormRequest;

class LoginApiRequet extends ApiFormRequst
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

            'phone_number' => ['required' , 'regex:/^09(1[0-9]|9[0-4]|3[0|3|5-9]|0[0-5]|2[0-2])-?[0-9]{3}-?[0-9]{4}$/' ,'exists:users,phone_number'],
        ];
    }
}
