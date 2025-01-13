<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListVisaController extends Controller
{
    public function index()
    {
        return view('customer.visa.visaAppointment');
    }

    public function processStep(Request $request)
    {
        $validated = $request->validate([
            'step' => 'required|integer',
            'data' => 'required|array',
        ]);

        $step = $validated['step'];
        $data = $validated['data'];

        // Process steps and store data in the session or database
        session(["step_$step" => $data]);

        return response()->json(['success' => true, 'next_step' => $step + 1]);
    }

    public function uploadDocuments(Request $request)
    {
        $request->validate([
            'documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $uploadedDocs = [];
        foreach ($request->file('documents') as $document) {
            $path = $document->store('visa-documents', 'public');
            $uploadedDocs[] = $path;
        }

        // Save uploaded documents for the user
        $user = Auth::user();
        $user->uploaded_documents = json_encode($uploadedDocs);
        $user->save();

        return response()->json(['success' => true, 'documents' => $uploadedDocs]);
    }
}
