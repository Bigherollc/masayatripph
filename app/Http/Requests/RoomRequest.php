<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class RoomRequest extends FormRequest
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
            'hotelId' => 'required|exists:hotels,id',
            'roomTypeId' => 'required|exists:roomTypes,id',
            'fromDate' => 'required|date|before_or_equal:toDate',
            'toDate' => 'required|date|after_or_equal:fromDate',
            'noOfPax' => 'required|integer|min:1',
            'allocation' => 'required|integer|min:1',
            'markupPercentage' => 'required|numeric|between:0,100',
            'contractPrice' => 'required|numeric|min:0',
            'sellingPrice' => 'required|numeric|min:0',
            'masayaPoints' => 'required|integer|min:0',
            'highlight' => 'required|string|max:255',
            'status' => 'required',
            'currency' => 'required',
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
