<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Services\OTPService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    protected $otpService;

    public function __construct(OTPService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function requestOTP(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;
        $key = 'otp-request:' . $email;

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return response()->json(['message' => 'Too many OTP requests. Please try again later.'], 429);
        }

        $otp = $this->otpService->generateOTP($email);

        // In a real app, send mail. For demo, log it and print to console.
        Log::info("OTP for {$email}: {$otp}");
        error_log("\n=========================================\nOTP for {$email}: {$otp}\n=========================================\n");
        RateLimiter::hit($key, 60);

        return response()->json(['message' => 'OTP sent successfully. (Check logs for demo)']);
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        if (!$this->otpService->verifyOTP($request->email, $request->otp)) {
            return response()->json(['message' => 'Invalid or expired OTP.'], 401);
        }

        $user = User::firstOrCreate(
            ['email' => $request->email],
            ['name' => strstr($request->email, '@', true) ?: 'User']
        );

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'needs_password' => is_null($user->password),
        ]);
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();
        $user->password = bcrypt($request->password);
        $user->save();

        return response()->json(['message' => 'Password set successfully.']);
    }
}
