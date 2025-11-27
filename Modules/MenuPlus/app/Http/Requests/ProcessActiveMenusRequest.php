<?php

namespace Modules\MenuPlus\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessActiveMenusRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'integer', 'gt:0', 'exists:menu_locations,id'],
            'items.*.menu' => ['sometimes', 'nullable', 'integer', 'gt:0', 'exists:menus,id'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages()
    {
        return [
            'items.*.id' => 'The id must be a valid display location.',
            'items.*.menu' => 'The menu must be valid.',
        ];
    }
}
