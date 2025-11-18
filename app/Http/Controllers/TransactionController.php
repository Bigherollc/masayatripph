            // from admin
            if ($request->input('origin') != null && $request->input('origin') == 'Admin') {
                if ($request->input('isEmailEnabled') != null && $request->input('isEmailEnabled') == 1) {
                    Mail::to($hotelEmail)->send(new HotelConfirmation($details));
                    Mail::to([$customerEmail, $guestInformation['email']])->send(new CustomerConfirmation($details));
                }
            } else {
                // Fire HotelBooking event instead of sending email directly
                event(new \Modules\EmailTemplates\Events\HotelBooking(auth()->user(), $transaction, [
                    'hotelName' => $hotelName,
                    'email' => $hotelEmail,
                    'address' => $location,
                    'city' => '',
                    'country' => '',
                    'contactNumber' => $hotelNo,
                    'checkIn' => $hotelCheckIn,
                    'checkOut' => $hotelCheckOut,
                ]));
            }