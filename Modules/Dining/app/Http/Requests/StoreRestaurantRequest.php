<?php

namespace Modules\Dining\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRestaurantRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'franchise_id' => 'nullable',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'description' => 'required|string',
            'street_address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'longitude' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'contract_expiration' => 'nullable|date',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_number' => 'nullable|string|max:20',
            'is_24_7' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'contract_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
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
