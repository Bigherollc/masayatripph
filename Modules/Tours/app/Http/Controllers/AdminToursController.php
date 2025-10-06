<?php

namespace Modules\Tours\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TravelPackage;

class AdminToursController extends Controller
{
    public function index($category = null, $subCategory = null, $touristType = null)
    {
        $data = [
            'pageType' => 'withHeader',
            'category' => $category,
            'subCategory' => $subCategory,
            'touristType' => $touristType,
        ];

        return view('tours::admin.index', $data);
    }

    public function create($category = null, $subCategory = null, $touristType = null)
    {
        $data = [
            'pageType' => 'withHeader',
            'category' => $category,
            'subCategory' => $subCategory,
            'touristType' => $touristType,
        ];

        return view('tours::admin.create', $data);
    }

    public function edit($category, $subCategory, $touristType, $id)
    {
        $data = [
            'pageType' => 'withHeader',
            'category' => $category !== 'all-type' ? $category : null,
            'subCategory' => $subCategory !== 'all-subtype' ? $subCategory : null,
            'touristType' => $touristType !== 'all-tourist-type' ? $touristType : null,
            'id' => $id,
        ];

        return view('tours::admin.edit', $data);
    }
    public function manageTour($id)
    {

        $travelPackage = TravelPackage::findOrFail($id);

        return view('tours::admin.manage_tour', [
            'pageType' => 'withHeader',
            'travelPackage' => $travelPackage,
        ]);
    }

}
