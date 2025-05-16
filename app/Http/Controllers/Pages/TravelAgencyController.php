<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\Country;
use App\Models\TravelAgency;
use App\Traits\Actions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class TravelAgencyController extends Controller
{
    use Actions;

    public function index()
    {
        $travelAgencies = TravelAgency::get();
        $countries = Country::select([
            'id',
            'code',
            'name'
        ])->get();

        return view('travelAgency.index', [
            'pageType' => 'withHeader',
            'travelAgencies' => $travelAgencies,
            'countries' => $countries,
        ]);
    }

    public function store(Request $request)
    {

        $travelAgency = new TravelAgency([
            'travelAgency' => $request->input('travelAgency'),
            'contactPerson' => $request->input('contactPerson'),
            'contactNumber' => $request->input('contactNumber'),
            'email' => $request->input('email'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'country' => $request->input('country'),
            'status' => 1,
        ]);

        $this->saveAction(auth()->id(), 'Add Travel Agency', 'Added ' . $request->input('travelAgency') . ' in Travel Agency');
        $travelAgency->save();

        return redirect()->back()->withInput()->with([
            'response' => $travelAgency,
            'pageType' => 'withHeader',
        ]);
    }

    public function show($id)
    {
        $travelAgency = TravelAgency::where('id', $id)->first();
        $countries = Country::select(['id', 'code', 'name'])->get();

        return view('travelAgency.edit', [
            'pageType' => 'withHeader',
            'travelAgency' => $travelAgency->travelAgency,
            'countries' => $countries,
        ]);
    }

    public function update(Request $request, $id)
    {
        $status = $request->input('status') == 'on' ? 1 : 0;

        $travelAgency = TravelAgency::find($id);
        $travelAgency->travelAgency = $request->input('travelAgency');
        $travelAgency->contactPerson = $request->input('contactPerson');
        $travelAgency->contactNumber = $request->input('contactNumber');
        $travelAgency->email = $request->input('email');
        $travelAgency->address = $request->input('address');
        $travelAgency->city = $request->input('city');
        $travelAgency->country = $request->input('country');
        $travelAgency->status = $status;
        $travelAgency->save();

        $this->saveAction(auth()->id(), 'Update Travel Agency', 'Updated ' . $request->input('travelAgency') . ' in Travel Agency');;

        return redirect()->back()->withInput()->with([
            'response' => ['message' => 'Travel Agency Updated!'],
            'pageType' => 'withHeader',
        ]);
    }

    public function delete($id)
    {

        TravelAgency::find($id)->delete();

        return redirect()->back()->withInput()->with([
            'response' => ['message' => 'Travel Agency Deleted!'],
            'pageType' => 'withHeader',
        ]);

    }
}
