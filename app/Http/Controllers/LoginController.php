<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required|string',
        ]);
        if($validator->fails()) 
        {
            return response()->json(['data' => [
                'message' => 'All fields required.',
            ]]);

            //return $validator->messages();
        }

        $credentials = request(['email','password']);

        if(!Auth::attempt($credentials)) {
            return response()->json(['data' => [
                'message' => 'Invalid Credentials.',
            ]]);
               // return response()->json(['message' => 'Unauthorized'],401);
        }

        $user = $request->user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['data' => [
            'message' => 'Login successful',
            'user' => Auth::user(),
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]]);

    }

}