<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class HotelRequest extends FormRequest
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
            'propertyTypeId' => 'required|integer|exists:hotelPropertyTypes,id',
            'hotelName' => 'required|string|unique:hotels,hotelName,'.$this->id,
            // 'contactPerson' => 'required|string',
            'email' => 'required|email|max:255|unique:hotels,email,'.$this->id,
            'address' => 'required|string',
            'city' => 'required|string',
            'country' => 'required|string',
            'contactNumber' => 'required',
            'description' => 'required',
            'starRating' => 'required|numeric',
            'contractExpiration' => 'required|date',
            'contract' => 'required|string',
            'minimumRate' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'checkIn' => 'required',
            'checkOut' => 'required',
            'primaryImageIndex' => 'required',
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
