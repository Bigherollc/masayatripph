<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class HotelContactPersonRequest extends FormRequest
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
            'contactPeople.*.firstName' => 'required|string|max:255',
            'contactPeople.*.lastName' => 'required|string|max:255',
            'contactPeople.*.email' => 'required|email|max:255',
            'contactPeople.*.mobileNumber' => 'nullable|max:11', 
            // 'hotelId' => 'required|integer|exists:hotels,id',
            'contactPeople.*.designation' => 'required',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            'success' => false,
            'message' => 'Error',
            'errors' => $validator->messages(),
         ]);   

         throw (new ValidationException($validator, $response));
    }
}