<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\HotelPropertyType;
use App\Traits\Actions;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class HotelPropertyTypeController extends Controller
{

    use Actions;
    public function index()
    {
        try {
            $propertyTypes = HotelPropertyType::get();

            return view('propertyType.index', [
                'pageType' => 'withHeader',
                'propertyTypes' => $propertyTypes,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $propertyType = new HotelPropertyType([
                'propertyType' => $request->input('propertyType'),
            ]);

            $propertyType->save();

            $this->saveAction(auth()->id(), 'Add Hotel Property Type','Added '.$request->input('propertyType').'  in Hotel Property Type');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Property Type Created!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $propertyType = HotelPropertyType::find($id);

            return view('propertyType.edit', [
                'pageType' => 'withHeader',
                'propertyType' => $propertyType,
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $propertyType = HotelPropertyType::find($id);
            $propertyType->propertyType = $request->input('propertyType');
            $propertyType->save();

            $this->saveAction(auth()->id(), 'Update Hotel Property Type','Update '.$request->input('propertyType').'  in Hotel Property Type');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Property Type Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
