<?php

namespace App\Services;

use App\Models\Otp;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class OTPService
{
    /**
     * Generate a new 6-digit OTP and store its hash.
     */
    public function generateOTP(string $email): string
    {
        $otp = (string) rand(100000, 999999);
        
        Otp::create([
            'email' => $email,
            'otp_hash' => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);

        return $otp;
    }

    /**
     * Verify the provided OTP for the given email.
     */
    public function verifyOTP(string $email, string $otp): bool
    {
        $otpRecord = Otp::where('email', $email)
            ->where('expires_at', '>', Carbon::now())
            ->whereNull('used_at')
            ->latest()
            ->first();

        if (!$otpRecord || !Hash::check($otp, $otpRecord->otp_hash)) {
            return false;
        }

        $otpRecord->update(['used_at' => Carbon::now()]);

        return true;
    }
}
