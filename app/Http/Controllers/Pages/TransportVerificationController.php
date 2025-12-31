<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\TransportBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransportVerificationController extends Controller
{
    /**
     * Show verification form
     */
    public function show(Request $request)
    {
        $ref = $request->query('ref');
        $bookingNumber = null;

        if ($ref) {
            try {
                $bookingNumber = \Illuminate\Support\Facades\Crypt::decryptString($ref);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                // Handle invalid hash, maybe log or leave null
            }
        }

        $data = [
            'pageType' => 'withHeader',
        ];

        return view('transport.verification', [
            'booking_number' => $bookingNumber
        ], $data);
    }

    /**
     * Verify booking
     */
    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'booking_number' => 'required|string|exists:transport_bookings,booking_number',
            'otp' => 'required|string|size:6',
            'drivers_code' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $booking = TransportBooking::with('vehicle')
            ->where('booking_number', $request->booking_number)
            ->first();

        // 1. Check OTP
        if ($booking->otp !== $request->otp) {
            return redirect()->back()->withErrors(['otp' => 'Invalid OTP provided.'])->withInput();
        }

        // 2. Check Drivers Code
        if (!$booking->vehicle || $booking->vehicle->drivers_code !== $request->drivers_code) {
            return redirect()->back()->withErrors(['drivers_code' => 'Invalid Drivers Code.'])->withInput();
        }

        // Success
        return redirect()->back()->with('success', 'Booking verified successfully! Passenger: ' . $booking->customer_name);
    }
}
