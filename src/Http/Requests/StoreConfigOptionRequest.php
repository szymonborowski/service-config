<?php

namespace SzymonBorowski\ServiceConfig\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConfigOptionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'value' => ['required', 'string', 'max:255'],
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
