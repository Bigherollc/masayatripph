<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\TransportBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransportVerificationController extends Controller
{
    public function show(Request $request)
    {
        $ref = $request->query('ref');
        $bookingNumber = null;

        if ($ref) {
            try {
                $bookingNumber = \Illuminate\Support\Facades\Crypt::decryptString($ref);
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                return redirect()->back()->withErrors(['error' => 'Invalid booking reference.']);
            }
        }

        $data = [
            'pageType' => 'withHeader',
        ];
        // $bookingNumber = 'TRN-2025-00004';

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

        if ($booking->otp !== $request->otp) {
            return redirect()->back()->withErrors(['otp' => 'Invalid OTP provided.'])->withInput();
        }
        if (!$booking->vehicle || $booking->vehicle->drivers_code !== $request->drivers_code) {
            return redirect()->back()->withErrors(['drivers_code' => 'Invalid Drivers Code.'])->withInput();
        }

        $booking->status = 'completed';
        $booking->save();

        return redirect()->back()->with('success', 'Booking verified successfully! Passenger: ' . $booking->customer_name);
    }
}
