<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\HotelFacility;
use App\Traits\Actions;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class FacilityController extends Controller
{
    use Actions;

    public function index()
    {
        try {

            $categories = FacilityCategory::all();
            $facilities = Facility::with('category')->get();

            return view('settings.facility.index', [
                'pageType' => 'withHeader',
                'facilities' => $facilities,
                'categories' => $categories,
            ]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            $categories = FacilityCategory::all();

            return view('settings.facility.create', [
                'pageType' => 'withHeader',
                'categories' => $categories,
            ]);
         } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {

            $facility = new Facility([
                'categoryId' => $request->input('categoryId'),
                'facility' => $request->input('facility'),
            ]);

            $facility->save();

            $this->saveAction(Auth::id(), 'Add Facility Category', 'Added '.$request->input('category').' in Facilities');

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Facility Category Created!'],
                'pageType' => 'withHeader',
            ]);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function show($id)
    {
        try {
            $facility = Facility::find($id);
            $categories = FacilityCategory::all();

            return view('settings.facility.edit', [
                'pageType' => 'withHeader',
                'facility' => $facility,
                'categories' => $categories,
            ]);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }

    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $facility = Facility::find($id);
            $facility->categoryId = $request->input('categoryId');
            $facility->facility = $request->input('facility');
            $facility->save();

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Facility Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollback();
            throw new \Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();
            $facility = Facility::find($id);
            $hotelFacility = HotelFacility::where('facilityId', $id)->first();

            if ($hotelFacility) {
                $hotelFacility->delete();
            }

            $facility->delete();

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Facility Deleted!'],
                'pageType' => 'withHeader',
            ]);

        } catch (ClientException $e) {
            DB::rollback();
            throw new \Exception($e->getMessage());
        }
    }
}
