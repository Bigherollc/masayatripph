<?php

namespace Modules\MenuPlus\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcessMenuLocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $idRules = ['required', 'integer', 'gt:0', 'exists:menu_locations,id'];

        if ($this->method() == 'DELETE') {
            return [
                'id' => $idRules,
            ];
        }

        return [
            'id' => [Rule::when($this->method() == 'PUT', $idRules)],
            'name' => ['required', 'string', 'max:255', Rule::when($this->method() == 'PUT', "unique:menu_locations,name,{$this->id}", 'unique:menu_locations,name')],
            'code' => ['required', 'string', 'max:255'],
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
