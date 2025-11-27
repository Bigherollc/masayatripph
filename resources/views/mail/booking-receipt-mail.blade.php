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

                            <p>Thank you for your recent booking with us! Attached you will find your receipt and invoice for your records. We appreciate your business and are excited to serve you.</p>

                            <p>If you have any questions or need further assistance, please do not hesitate to reach out to us.</p>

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
