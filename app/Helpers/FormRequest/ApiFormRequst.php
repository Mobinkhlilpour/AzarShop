<?php

namespace App\Helpers\FormRequest;

use App\RestfullApi\Fecade\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class ApiFormRequst extends FormRequest
{
    protected function failedValidation(Validator $validator)
    {
       throw new HttpResponseException(response()->json([
           'erorr' => $validator->errors()
       ]));


    }

}
