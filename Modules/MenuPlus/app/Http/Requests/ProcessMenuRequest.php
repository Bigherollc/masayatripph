<?php

namespace Modules\MenuPlus\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcessMenuRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $idRules = ['required', 'integer', 'gt:0', 'exists:menus,id'];

        if ($this->method() == 'DELETE') {
            return [
                'id' => $idRules,
            ];
        }

        return [
            'id' => [Rule::when($this->method() == 'PUT', $idRules)],
            'name' => ['required', 'string', Rule::when($this->method() == 'PUT', "unique:menus,name,{$this->id}", 'unique:menus,name')],
            'location' => ['required', 'string', 'max:255'],
            'active' => ['sometimes', 'boolean'],
            'items' => ['array'],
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
