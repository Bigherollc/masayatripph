<?php

namespace Modules\Dining\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherRestaurantRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'unique' => 'required|string|max:255|unique:voucher_restaurant,unique',
            'validity_from' => 'nullable|date',
            'validity_to' => 'nullable|date|after_or_equal:validity_from',
            'masaya_points' => 'nullable|integer|min:0',
            'quantity' => 'nullable|integer|min:1',
            'max_amount' => 'nullable|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'restaurant_id' => 'required|exists:restaurants,id',
            'status' => 'nullable|boolean',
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
