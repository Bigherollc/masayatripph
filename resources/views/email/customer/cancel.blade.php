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
                @if ($details['cancellationFee'] == 0)
                    <h1>Your booking has been canceled FREE of charge.</h1>
                @else
                    <h1>Your booking has been canceled with {{ $details['currency'] }} {{ number_format($details['cancellationCost']) }} ({{ $details['cancellationFee'] }}) % charge.</h1>
                @endif
                <p>Dear {{ $details['firstName'] }},</p>
                <p>
                    We appreciate you letting us know about your change of plans. Thank you for considering our services. We hope to have you here at {{ $details['hotelName'] }} soon.
                </p>
            </td>
        </tr>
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
                <p>Please see cancelled booking details below.</p>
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
                <p>{{ $details['mobileNo'] }}</p>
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
                <p>{{ $details['email'] }}</p>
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
                <b>Reason for Cancellation</b>
            </td>
            <td style="padding-right: 16px;">
                <p>{{ $details['reasonForCancellation'] }}</p>
            </td>
        </tr>
    </table>

    <table role="presentation" style="margin: auto; width: 600px; border-radius: 16px; background: #fb01e221; color:#FB01E4;padding: 16px 0; margin-top:24px;">
        <tr>
            <td style="text-align: center">
                <h3>Cancellation Fee</h3>
            </td>
            <td style="text-align: center">
                @if ($details['cancellationFee'] == 0)
                    <h3> FREE</h3>
                @else
                    <h3> {{ $details['currency'] }} {{ number_format($details['cancellationCost']) }}</h3>
                @endif
            </td>
        </tr>
    </table>
</body>

</html>
