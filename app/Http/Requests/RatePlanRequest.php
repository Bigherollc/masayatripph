<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RatePlanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'hotelId' => 'integer|exists:hotels,id',
            'planName' => [
                        'required',
                        Rule::unique('ratePlans','planName')->ignore($this->id)->where(function ($query) {
                            $query->where('hotelId', $this->hotelId)->where('validUntil', '>=', date('Y-m-d'));
                        }),
                        ],
            'validFrom' => 'required|date',
            'validUntil' => 'required|date|after_or_equal:validFrom',
            'inclusions' => 'required'
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            'success' => false,
            'message' => 'Error',
            'errors' => $errors,
         ]);   

         throw (new ValidationException($validator, $response));
    }
}
