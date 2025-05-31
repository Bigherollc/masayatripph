<?php

namespace Modules\Maileditor\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MaileditorController extends Controller
{
    protected MailEclipse $mailEclipse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('maileclipse::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('maileditor::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('maileditor::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('maileditor::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}

    public function preview(string $mailable)
    {
        $mailable = urldecode($mailable);

        if (!class_exists($mailable)) {
            abort(404, 'Mailable not found.');
        }

        try {
            $mailableInstance = app($mailable);
            $rendered = $mailableInstance->render();
        } catch (\Throwable $e) {
            $rendered = "<div class='text-red-600'>Error rendering mailable: {$e->getMessage()}</div>";
        }

        return view('maileditor::preview', [
            'mailable' => $mailable,
            'html' => $rendered,
        ]);
    }
}
