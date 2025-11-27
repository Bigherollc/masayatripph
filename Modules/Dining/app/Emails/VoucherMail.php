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
        $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($this->transaction->userVouchers->first()->unique_identifier);

        $footerSettings = GeneralSetting::where('category', 'footer_setting')->first();
        $supportEmail = !empty($footerSettings) ? $footerSettings->payload['contact_email'] : 'booking@masayatrip.com';
        $supportPhoneNumber = !empty($footerSettings) ? $footerSettings->payload['contact_phone'] : '+63 2 88019702';

        return $this->subject('Your Masaya Voucher')
            ->view('dining::emails.voucher')
            ->with([
                'transaction' => $this->transaction,
                'qrCodeUrl' => $qrCodeUrl,
                'supportEmail' => $supportEmail,
                'supportPhoneNumber' => $supportPhoneNumber,
            ]);
    }
}
