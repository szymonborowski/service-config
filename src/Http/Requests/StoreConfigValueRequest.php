<?php

namespace SzymonBorowski\ServiceConfig\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConfigValueRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'value' => ['required'],
        ];
    }
}
