<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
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
    <style>
        * {
            font-family: Arial, sans-serif;

        }

        :root {
            color-scheme: light only;
        }

        .container {
            margin: auto;
            width: 600px;
        }

        .section {
            padding: 24px 0;
            padding-top: 42px;
        }

        .icon-small-text {
            width: 20px;
        }

        .icon-small-text img {

            height: 20px;
        }

        .text-small-title {
            width: 160px;
            padding: 16px 4px;
        }

        .list-container {
            border: 1px solid #ccc;
        }

        .list-container tr {
            vertical-align: middle;
        }



        .spacing {
            border-bottom: 1px solid #ccc;
        }

        @media print {
            .list-container {
                border: 1px solid #ccc;
            }

            .spacing {
                border-bottom: 1px solid #ccc;
            }
        }
    </style>
</head>

<body style="margin:0;padding:0; font-size: 16px;">
    <table class="container section" role="presentation">
        <tr>
            <td> <img src="{{ asset('images/masaya-logo.png') }}" alt="icon" style="height: 4rem"></td>
            <td style="text-align: end">
                <p>Booking No. <b>34942220786</b></p>
            </td>
        </tr>
    </table>

    <table class="container section" role="presentation">
        <tr>
            <td colspan="2">
                <h2>Thanks, [Name] ! Your booking in [Hotel Name] is confirmed.</h2>
            </td>
        </tr>
        <tr>
            <td class="icon-small-text">
                <img src="{{ asset('images/emailIcon/check.png') }}" alt="icon">
            </td>
            <td>
                <p><b>[Hotel Name]</b> is expecting you on <b>[Check in]</b></p>
            </td>

        </tr>
        <tr>
            <td class="icon-small-text">
                <img src="{{ asset('images/emailIcon/check.png') }}" alt="icon">
            </td>
            <td>
                <p>
                    This booking in non-cancellable and non-refundable.
                </p>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <h2 style="padding-top: 32px; line-height: 0%">[Hotel Name]</h2>
            </td>
        </tr>
        <tr>
            <td class="icon-small-text">
                <img src="{{ asset('images/emailIcon/notif.png') }}" alt="icon">

            </td>
            <td>
                <p>Thank you for choosing us!</p>
            </td>
        </tr>
    </table>
    <h2 class="container section">Booking Details</h2>
    <table class="container list-container" role="presentation">

        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/room.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Room</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/inclusions.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Inclusions</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/checkIn.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Check-in</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/checkOut.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Check-out</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>

        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/reservation.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Your reservation</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/location.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Location</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>

        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/phone.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Phone</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/email.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Email</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="3" class="spacing"></td>
        </tr>
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/cancellation.png') }}" alt="icon">
            </td>
            <td class="text-small-title">
                <b>Cancellation policy</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
    </table>

    <h2 class="container section">Price Details</h2>
    <table class="container list-container" role="presentation">
        <tr>
            <td style="padding-right: 16px;padding-left: 16px">
                {{-- <p>{{ $details['reservation'] }}</p> --}}
                <p>Lorem ipsum dolor sit.</p>
            </td>
        </tr>
        <tr>
            <td class="spacing"></td>
        </tr>
        <tr>
            <td style="padding-right: 16px;padding-left: 16px">
                <p> Total Price: <b style="color: #0051FD;">1234124</b></p>
            </td>
        </tr>
    </table>


    <table class="container section">
        <tr>
            <td>
                <h2 style="line-height: 0%;">Payment info</h2>
            </td>
        </tr>
        <tr>
            <td>
                <p style="margin: 0;">Lorem ipsum, dolor sit amet</p>
            </td>
        </tr>
    </table>

    <table class="container list-container" role="presentation">
        <tr>
            <td class="icon-small-text" style="padding-left: 16px">
                <img src="{{ asset('images/emailIcon/maya.png') }}" alt="icon">
            </td>
            <td class="text-small-title" style="padding-right: 16px">
                <b>zA****************
                </b>
            </td>
        </tr>
        <tr>
            <td colspan="2" class="spacing"></td>
        </tr>
        <tr>
            <td class="text-small-title" style="padding-left: 16px">
                <b>Guest Name</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="2" class="spacing"></td>
        </tr>
        <tr>
            <td class="text-small-title" style="padding-left: 16px">
                <b>Email</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="2" class="spacing"></td>
        </tr>
        <tr>
            <td class="text-small-title" style="padding-left: 16px">
                <b>Mobile No.</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>
        <tr>
            <td colspan="2" class="spacing"></td>
        </tr>
        <tr>
            <td class="text-small-title" style="padding-left: 16px">
                <b>Special Request(s)</b>
            </td>
            <td style="padding-right: 16px">

            </td>
        </tr>

    </table>


</body>

</html>
