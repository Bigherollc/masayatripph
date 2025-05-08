@extends('mail.mail-layout.mail-layout')
@section('content')
    <table width="100%" class="email-container" height="100%" cellpadding="0" cellspacing="0" border="0" style="height: 100vh; width: 100%; display: table">
        <tr style="display: table-row; height: 100%;">
            <td  align="center" valign="middle" class="email-padding" style="display: table-cell; vertical-align: middle; padding: 30px;">
                <table cellpadding="0" class="content-padding" cellspacing="0" style="max-width: 700px; width: 100%; background-color: #ffffff;">
                    <tr>
                        <td align="center">
                            <img src="{{ $message->embed(public_path() . '/images/masaya-logo.png') }}" alt="icon" style="height: 4rem;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 20px">
                            <p style="padding-top: 20px">Dear <strong>{{ $details['guestName'] }}</strong>,</p>

                            <p style="padding-top: 20px">Thank you for choosing <strong>{{config('app.name')}}</strong> for your travel needs! We are pleased to confirm your booking.</p>

                            <p style="padding-top: 20px"><strong>Here are your reservation details:</strong></p>

                            <table style="width: 100%; margin-bottom: 20px; border: 1px solid #e0e0e0; padding: 10px; vertical-align: top; border-collapse: collapse;">
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Booking ID:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['transactionNumber'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Hotel Name:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['hotelName'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Room Details:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['roomType'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Check-in Date:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['checkIn'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Check-out Date:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['checkOut'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Summary of Charges:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['amountPaid'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Hotel Address:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">{{ $details['location'] }}</td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Policy:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">
                                        @if ($details['paymentMethod'] == 'Masaya Points')
                                            <p>This booking is non-cancellable and non-refundable.</p>
                                        @else
                                            @if ($details['cancellationFee'] == 0)
                                                <p>You can cancel for FREE until {{ $details['cancelUntil'] }} 11:59 PM (PST).</p>
                                            @else
                                                <p>You can cancel until {{ $details['cancelUntil'] }} 11:59 PM (PST).</p>
                                                <p>Cancellation Cost: <b>{{ $details['currency'] }} {{ number_format($details['cancellationCost']) }}</b></p>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            </table>


                            <p style="padding-top: 20px">For any changes or inquiries, please contact us at <strong>{{$details['hotelEmail']/$details['hotelNo'] }} }}}}</strong>.</p>

                            <p style="padding-top: 20px">We wish you a wonderful stay and safe travels!</p>

                            <p style="padding-top: 20px">Best regards,<br><strong>The Masaya Team</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>@endsection
