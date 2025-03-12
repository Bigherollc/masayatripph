<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Dining\Http\Requests\FormRequestFranchise;
use Modules\Dining\Models\Franchise;

class FranchiseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Franchise::query();

        if ($search = request('search')) {
            $query->where('alias', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%");
        }

        $franchises = $query->paginate(10);

        return view('dining::admin.franchise.index', [
            'franchises' => $franchises,
            'pageType' => 'withHeader',
            'search' => $search
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dining::create');
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(FormRequestFranchise $request)
    {
        Franchise::create($request->validated());

        return redirect()->route('franchise.index');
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
        return view('dining::admin.franchise.edit', [
            'franchise' => Franchise::find($id),
            'pageType' => 'withHeader'
        ]);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        Franchise::find($id)->update($request->all());

        return redirect()->route('franchise.index');
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        Franchise::destroy($id);

        return redirect()->route('franchise.index');
    }

    /**
     * Activate the specified restaurant.
     */
    public function activate($id)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->activate();

        return redirect()->route('franchise.index')->with('success', 'Franchise activated successfully.');
    }

    /**
     * Deactivate the specified restaurant.
     */
    public function deactivate($id)
    {
        $franchise = Franchise::findOrFail($id);
        $franchise->deactivate();

        return redirect()->route('franchise.index')->with('success', 'Franchise deactivated successfully.');
    }
}
