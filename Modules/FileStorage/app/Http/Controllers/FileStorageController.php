<?php

namespace Modules\FileStorage\Http\Controllers;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Modules\FileStorage\Models\FileStorageSetting;

class FileStorageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pageType = ''; 
        return view('filestorage::index')->with('pageType', $pageType); // Pass the variable to the view using with
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('filestorage::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $fileSettings = FileStorageSetting::find(1);

        if($fileSettings) {
            $fileSettings->storage = $data['storage'];
            $fileSettings->save();
        } else {
            FileStorageSetting::create($data);
        }

        return redirect()->route('file-storage.index')->with('success', 'File storage settings updated successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('filestorage::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('filestorage::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
