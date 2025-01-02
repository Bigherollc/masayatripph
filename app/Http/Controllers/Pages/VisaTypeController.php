<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class VisaTypeController extends Controller
{
    public function index()
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/visa/type',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);
            return view('visaType.index',[
                'pageType' => 'withHeader',
                'visaTypes' => $response['visaTypes']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function create()
    {
        try {
            return view('visaType.create',[
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function show($id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            $response = $client->request('GET', env('API_URL') . '/visa/type/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);
            return view('visaType.edit',[
                'pageType' => 'withHeader',
                'visaType' => $response['visaType']
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function store(Request $request)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('image'))
            {
                $validator = Validator::make($request->all(), [
                    'image' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $image = Storage::disk('s3')->put('visa_type', $request->file('image'));
            }
            else
            {
                $response = ['errors' => array('Image is required.'), 'message' => 'Image Error'];
                return redirect()->back()->withInput()->with([
                    'response' => $response, 
                    'pageType' => 'withHeader',
                ]);
            }

            $response = $client->request('POST', env('API_URL') . '/visa/type',[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'visaType' => $request->input('visaType'),
                    'description' => $request->input('description'),
                    'imagePath' => $image
                ]
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }

    public function update(Request $request, $id)
    {
        try {             
            $client = new \GuzzleHttp\Client();
            $token = Auth::user()->createToken('auth_token')->plainTextToken;

            if($request->hasFile('image'))
            {
                $validator = Validator::make($request->all(), [
                    'image' => 'max:2048',
                ]);
                if($validator->fails())
                {
                    $response = ['errors' => array($validator->messages()->all()), 'message' => 'Error'];

                    return redirect()->back()->withInput()->withErrors($response['errors'])->with([
                        'response' => $response, 
                        'pageType' => 'withHeader',
                    ]);
                }
                $image = Storage::disk('s3')->put('visa_type', $request->file('image'));
            }
            else
            {
                $image = $request->input('savedImage');
            }
            $response = $client->request('PUT', env('API_URL') . '/visa/type/' . $id,[
                'headers' => [
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $token,
                ],
                'json' => [
                    'visaType' => $request->input('visaType'),
                    'description' => $request->input('description'),
                    'imagePath' => $image
                ]
            ]);           
            $response = json_decode($response->getBody()->getContents(),true);
            return redirect()->back()->withInput()->with([
                'response' => $response, 
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) { 
            throw new \Exception($e->getMessage()); 
        }
    }
}
