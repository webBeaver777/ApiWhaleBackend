<?php

namespace App\Support\ApiRequest;

use App\Support\ApiRequest\Traits\FailedValidation;
use App\Support\ApiRequest\Traits\ValidationData;
use Illuminate\Foundation\Http\FormRequest;

class ApiRequest extends FormRequest
{
    use FailedValidation;
    use ValidationData;
}
