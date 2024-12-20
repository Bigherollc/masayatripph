<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title></title>
    <!--[if mso]>
  <noscript>
    <xml>
      <o:OfficeDocumentSettings>
        <o:PixelsPerInch>96</o:PixelsPerInch>
      </o:OfficeDocumentSettings>
    </xml>
  </noscript>
  <![endif]-->

</head>



<body style="margin:0;padding:0; font-size: 16px;">
    <table role="presentation" style="margin: auto; width: 600px; padding: 42px 0 0 0;">
        <tr>
            <td><img src="{{ $message->embed(public_path() . '/images/masaya-logo.png') }}" alt="icon" style="height: 4rem;"></td>
            <td style="text-align: end;">
                <p>Booking No. <b style="color: #FB01E4;font-size:20px;">{{ $details['transactionNumber'] }}</b></p>
            </td>
        </tr>
    </table>

    <table role="presentation" style="margin: auto; width: 600px; padding: 42px 0 0 0;">
        <tr>
            <td colspan="2">
                <h1 style="padding-top: 32px;">Thanks, {{ $details['firstName'] }}! Your booking in {{ $details['hotelName'] }} is confirmed.</h1>
            </td>
        </tr>

        <tr>
            <td style="width: 20px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/check.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td>
                <p><b>{{ $details['hotelName'] }}</b> is expecting you on <b>{{ $details['checkIn'] }}</b></p>
            </td>
        </tr>

        <tr>
            <td style="width: 20px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/check.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td>
                @if ($details['paymentMethod'] == 'Masaya Points')
                    <p>This booking is non-cancellable and non-refundable.</p>
                @else
                    @if ($details['cancellationFee'] == 0)
                        <p>You can cancel for FREE until {{ $details['cancelUntil'] }} 11:59 PM (PST).</p>
                    @else
                        <p>You can cancel until {{ $details['cancelUntil'] }} 11:59 PM (PST) with {{ $details['cancellationFee'] }} % cancellation fee.</p>
                    @endif
                @endif
            </td>
        </tr>

        @if ($details['paymentMethod'] != 'Masaya Points')
            @if (strtotime($details['cancelUntil']) > strtotime(date('Y-m-d')))
                <tr>
                    <td style="width: 20px;">
                        <img src="{{ $message->embed(public_path('/images/emailIcon/check.png')) }}" alt="icon" style="height: 20px;">
                    </td>
                    <td>
                        <p>Use the link below to easily <a href="{{ $details['cancellationLink'] }}">cancel</a> your booking</p>
                    </td>
                </tr>
            @endif
        @endif

        <tr>
            <td colspan="2">
                <h2 style="padding-top: 32px; line-height: 0%">{{ $details['hotelName'] }}</h2>
            </td>
        </tr>

        <tr>
            <td style="width: 20px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/notif.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td>
                <p>Thank you for choosing us!</p>
            </td>
        </tr>
    </table>

    <h2 style="margin: auto; width: 600px; padding: 42px 0 12px 0;">Booking Details</h2>

    <table role="presentation" style="margin: auto; width: 600px; border: 1px solid #ccc; border-radius: 16px">
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/room.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Room</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['roomType'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/inclusions.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Inclusions</b>
            </td>
            <td style="padding-right: 16px;">
                @foreach ($details['ratePlan'] as $inclusion)
                    <p>{{ $inclusion['amenity']['amenity'] }}</p>
                @endforeach
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/checkIn.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Check-in</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['checkIn'] }} {{ $details['checkInTime'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/checkOut.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Check-out</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['checkOut'] }} {{ $details['checkOutTime'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/reservation.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Your reservation</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['reservation'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/location.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Location</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['location'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/phone.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Phone</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['hotelNo'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/email.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Email</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['hotelEmail'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                <img src="{{ $message->embed(public_path('/images/emailIcon/cancellation.png')) }}" alt="icon" style="height: 20px;">
            </td>
            <td style="width: 160px; padding: 16px 4px;">
                <b>Cancellation policy</b>
            </td>
            <td style="padding-right: 16px;">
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

    <h2 style="margin: auto; width: 600px; padding: 42px 0 12px 0;">Price Details</h2>

    <table role="presentation" style="margin: auto; width: 600px; border: 1px solid #ccc; border-radius: 16px">
        <tr>
            <td style="padding-right: 16px; padding-left: 16px;">
                <p>{{ $details['reservation'] }}</p>
            </td>
        </tr>
        <tr>
            <td style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="padding-right: 16px; padding-left: 16px;">
                <p>Total Price: <b style="color: #0051FD;">{{ $details['amountPaid'] }}</b></p>
            </td>
        </tr>
    </table>

    <table style="margin: auto; width: 600px; padding: 42px 0 12px 0;">
        <tr>
            <td>
                <h2 style="line-height: 0%;">Payment info</h2>
            </td>
        </tr>
        <tr>
            <td>
                <p style="margin: 0;">You've secured your reservation with {{ $details['paymentMethod'] }}.</p>
            </td>
        </tr>
    </table>

    <table role="presentation" style="margin: auto; width: 600px; border: 1px solid #ccc; border-radius: 16px">
        <tr>
            <td style="width: 20px; padding-left: 16px;">
                @if ($details['paymentMethod'] == 'Masaya Points' || $details['paymentMethod'] == 'Epic Points')
                    <small style="color: #FB01E4">{{ $details['paymentMethod'] }}</small>
                @else
                    <img src="{{ $message->embed(public_path('/images/emailIcon/maya.png')) }}" alt="icon" style="height: 20px;">
                @endif
            </td>
            <td style="width: 160px; padding-right: 16px;">
                <p>{{ substr($details['referenceNo'], 0, 2) }}****************{{ substr($details['referenceNo'], 18) }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 160px; padding-left: 16px;">
                <b>Guest Name</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['firstName'] }} {{ $details['lastName'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 160px; padding-left: 16px;">
                <b>Email</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['email'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 160px; padding-left: 16px;">
                <b>Mobile No.</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['mobileNo'] }}</p>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="border-bottom: 1px solid #ccc;"></td>
        </tr>
        <tr>
            <td style="width: 160px; padding-left: 16px;">
                <b>Special Request(s)</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['specialRequest'] }}</p>
            </td>
        </tr>
    </table>


</body>

</html>
