<?php

namespace Modules\Dining\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FormRequestFranchise extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:franchise,name',
            'alias' => 'required|string|max:255|unique:franchise,alias',
            'validity_from' => 'required|date|before:validity_to',
            'validity_to' => 'required|date|after:validity_from',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
