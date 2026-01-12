<?php

namespace Modules\Contact\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('contact::index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    // public function show($id)
    // {
    //     return view('contact::show');
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        $contact = ContactUs::findOrFail($id);
        return view('contact::edit', $data, compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, $id)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy($id)
    // {
    //     //
    // }

    public function exportData()
    {
        $contactEnquiries = ContactUs::get();

        if ($contactEnquiries->isEmpty()) {
            return back()->with('error', 'No Contact Enquiries found to export.');
        }

        $fileName = 'contact_enquiry_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0",
        ];

        $columns = ['SI', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Created At'];

        $callback = function () use ($contactEnquiries, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 1;
            foreach ($contactEnquiries as $row) {
                fputcsv($file, [
                    $i,
                    $row->name ?? 'N/A',
                    $row->email ?? 'N/A',
                    $row->phone ?? 'N/A',
                    $row->subject ?? 'N/A',
                    $row->message ? trim(html_entity_decode(strip_tags($row->message))) : 'N/A',
                    $row->created_at ? Date('Y-m-d', strtotime($row->created_at)) : 'N/A',
                ]);
                $i++;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
