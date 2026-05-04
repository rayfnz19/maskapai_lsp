<?php

namespace App\Services;

use App\Mail\OtpCodeMail;
use App\Models\EmailOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailOtpService
{
    public const OTP_EXPIRES_MINUTES = 5;

    public function issue(string $email): void
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        EmailOtp::updateOrCreate(
            ['email' => $email],
            [
                'code_hash' => Hash::make($code),
                'expires_at' => now()->addMinutes(self::OTP_EXPIRES_MINUTES),
                'attempts' => 0,
                'last_sent_at' => now(),
            ]
        );

        Mail::to($email)->send(new OtpCodeMail($code, self::OTP_EXPIRES_MINUTES));
    }
}

