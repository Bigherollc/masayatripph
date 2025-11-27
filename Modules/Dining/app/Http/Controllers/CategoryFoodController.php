<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Dining\Models\CategoryFood;

class CategoryFoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = CategoryFood::query();
        $categories = $query->paginate(10);

        return view('dining::admin.categoryFood.index', [
            'pageType' => 'withHeader',
            'categories' => $categories
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dining::admin.categoryFood.index', [
            'pageType' => 'withHeader'
        ]);
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(Request $request)
    {
        CategoryFood::create($request->all());

        return redirect()->route('categoryFood.index');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('dining::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('dining::admin.categoryFood.edit', [
            'category' => CategoryFood::find($id),
            'pageType' => 'withHeader'
        ]);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        CategoryFood::find($id)->update($request->all());

        return redirect()->route('categoryFood.index');
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        CategoryFood::destroy($id);

        return redirect()->route('categoryFood.index');
    }
}
