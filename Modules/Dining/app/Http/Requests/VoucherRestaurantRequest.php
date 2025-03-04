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
            'validity_from' => 'required|date',
            'validity_to' => 'required|date|after_or_equal:validity_from',
            'masaya_points' => 'nullable|integer|min:0',
            'quantity' => 'nullable|integer|min:1',
            'max_amount' => 'nullable|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'restaurant_id' => 'required|exists:restaurant,id',
            'status' => 'required|boolean',
            'discount_type' => 'required|string|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'usage_limit_coupon' => 'required|integer|min:0',
            'usage_limit_person' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'button_label' => 'nullable|string|max:255',
            'image_path' => 'nullable|string|max:255',
            'image_name' => 'nullable|string|max:255',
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
