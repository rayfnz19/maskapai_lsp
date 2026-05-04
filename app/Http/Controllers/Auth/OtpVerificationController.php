<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\EmailOtpService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OtpVerificationController extends Controller
{
    private const RESEND_COOLDOWN_SECONDS = 60;
    private const MAX_ATTEMPTS = 5;

    public function __construct(
        private readonly EmailOtpService $otpService
    ) {
    }

    public function show(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('otp_email', $request->query('email'));

        if (! $email) {
            return redirect()->route('register');
        }

        $pending = $request->session()->get('pending_registration');
        $existingUser = User::where('email', $email)->exists();

        if (! $existingUser && (! $pending || ($pending['email'] ?? null) !== $email)) {
            return redirect()->route('register')->withErrors([
                'email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar ulang.',
            ]);
        }

        $request->session()->put('otp_email', $email);

        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'digits:6'],
        ]);

        $otp = EmailOtp::where('email', $request->email)->first();

        if (! $otp) {
            return back()->withErrors(['code' => 'Kode OTP tidak ditemukan. Silakan kirim ulang OTP.']);
        }

        if ($otp->expires_at->isPast()) {
            $otp->delete();

            return back()->withErrors(['code' => 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang OTP.']);
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            return back()->withErrors(['code' => 'Terlalu banyak percobaan. Silakan kirim ulang OTP.']);
        }

        if (! Hash::check($request->code, $otp->code_hash)) {
            $otp->increment('attempts');

            return back()->withErrors(['code' => 'Kode OTP salah.']);
        }

        $pending = $request->session()->get('pending_registration');
        $existingUser = User::where('email', $request->email)->first();

        if (! $existingUser) {
            if (
                ! $pending ||
                ($pending['email'] ?? null) !== $request->email ||
                empty($pending['name']) ||
                empty($pending['password'])
            ) {
                throw ValidationException::withMessages([
                    'email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar ulang.',
                ]);
            }

            $existingUser = User::create([
                'name' => $pending['name'],
                'email' => $pending['email'],
                'password' => $pending['password'],
                'email_verified_at' => now(),
                'role' => 'user',
            ]);

            event(new Registered($existingUser));
        }

        $existingUser->forceFill(['email_verified_at' => now()])->save();
        $otp->delete();

        Auth::login($existingUser);
        $request->session()->regenerate();
        $request->session()->forget('otp_email');
        $request->session()->forget('pending_registration');

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    public function resend(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $pending = $request->session()->get('pending_registration');
        $existingUser = User::where('email', $request->email)->first();

        if (! $existingUser && (! $pending || ($pending['email'] ?? null) !== $request->email)) {
            throw ValidationException::withMessages([
                'email' => 'Sesi pendaftaran tidak ditemukan. Silakan daftar ulang.',
            ]);
        }

        $otp = EmailOtp::where('email', $request->email)->first();

        if (
            $otp &&
            $otp->last_sent_at &&
            $otp->last_sent_at->diffInSeconds(now()) < self::RESEND_COOLDOWN_SECONDS
        ) {
            return back()->withErrors([
                'code' => 'Tunggu 60 detik sebelum meminta OTP baru.',
            ]);
        }

        $this->issueOtp($request->email);
        $request->session()->put('otp_email', $request->email);

        return back()->with('status', 'OTP baru sudah dikirim ke email.');
    }

    public function issueOtp(string $email): void
    {
        $this->otpService->issue($email);
    }
}
