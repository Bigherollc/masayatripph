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
                            <p>On behalf of the entire team at The Masaya, we want to wish you a fantastic birthday filled with joy and happiness!</p>
                            <p>We're so grateful to have you as part of our community. To celebrate your special day, here's a little gift from us</p>
                            <p>You’ve received {{round($birthday_reward)}}.' Masaya Points on your account 🎁}</p>
                            <p>May this year bring you success, good health, and lots of wonderful moments.</p>
                            <p>Thank you again for choosing us!</p>
                            <div style="margin-top: 30px;">
                                <p style="padding-top: 20px">Best regards,<br><strong>The Masaya Team</strong></p>
                            </div>

                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>@endsection
