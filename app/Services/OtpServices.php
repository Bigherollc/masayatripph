<?php
namespace App\Services;
use App\Models\MemberVerificationCode;
use App\Models\User;
use App\Notifications\Otp;
use Carbon\Carbon;
use Request;

class OtpServices {

    public function generateOTP($id, $emailBody)
    {
        $user = User::find($id);
        $verificationCode = MemberVerificationCode::where('userId', $user->id)->latest()->first();
        $now = Carbon::now();

        if(!($verificationCode && $now->isBefore($verificationCode->expiresAt))){
            $otp = sprintf("%06d",rand(1,999999));
            MemberVerificationCode::create([
                'userId' => $user->id,
                'otp' => $otp,
                'expiresAt' => Carbon::now()->addMinutes(5)
            ]);

            $user->notify(new Otp($otp, $emailBody));
        }
    }

    public function resendOtp($id, $emailBody)
    {
        $user = User::find($id);
        $verificationCode = MemberVerificationCode::where('userId', $user->id)->latest()->first();
        $verificationCode->expiresAt = Carbon::now()->addMinutes(5);
        $verificationCode->save();
        $user->notify(new Otp($verificationCode->otp, $emailBody));
    }

    public function otpLogin($otp, $id)
    {
        $user = User::find($id);
        $verificationCode = MemberVerificationCode::where('userId', $id)->where('otp', $otp)->first();

        $now = Carbon::now();
        if (!$verificationCode) {
            return 'Your OTP is incorrect';
        } elseif($verificationCode && $now->isAfter($verificationCode->expiresAt)){
            return 'Your OTP has been expired';
        }

        if($user){
            // Expire The OTP
            $verificationCode->update([
                'expiresAt' => Carbon::now()
            ]);
        }

        return "OK";

    }

}
?>