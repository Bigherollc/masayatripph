<?php

namespace Modules\Dining\Emails;

use App\Models\Transaction;
use App\Models\GeneralSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Storage;
use Modules\Dining\Models\UserVoucher;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class VoucherMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;

    /**
     * Create a new message instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction->load([
            'userVouchers.voucherRestaurant.restaurant',                  // Another relationship
            'user',
        ]);
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        $qrCode = base64_encode(
        QrCode::format('png')
            ->size(300)
            ->errorCorrection('H')
            ->generate($this->transaction->userVouchers->first()->unique_identifier)
        );

        $footerSettings = GeneralSetting::where('category', 'footer_setting')->first();
        $supportPhoneNumber= !empty($footerSettings) ? $footerSettings->payload['contact_phone'] : '+63 2 88019702';
        $supportEmail = !empty($footerSettings) ? $footerSettings->payload['contact_email'] : 'booking@masayatrip.com';
   

        return $this->subject('Your Masaya Voucher')
            ->view('dining::emails.voucher')
            ->with([
                'transaction' => $this->transaction,
                'qrCode' => $qrCode,
                'supportEmail' => $supportEmail,
                'supportPhoneNumber' => $supportPhoneNumber,
            ]);
    }
}
