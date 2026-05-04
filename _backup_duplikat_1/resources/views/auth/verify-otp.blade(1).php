<x-guest-layout>
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #002B5B; padding: 20px; font-family: sans-serif;">
        <div style="width: 100%; max-width: 420px; background-color: #ffffff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <h2 style="text-align: center; color: #1e3a8a; font-size: 24px; font-weight: bold; margin-bottom: 10px;">VERIFIKASI OTP</h2>
            <p style="text-align: center; color: #6b7280; font-size: 14px; margin-bottom: 24px;">
                Masukkan 6 digit kode OTP yang dikirim ke
                <strong style="color: #1f2937;">{{ $email }}</strong>.
            </p>

            @if (session('status'))
                <div style="margin-bottom: 12px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 13px; border-radius: 8px; padding: 10px 12px;">
                    {{ session('status') }}
                </div>
            @endif

            @error('email')
                <div style="margin-bottom: 12px; background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 13px; border-radius: 8px; padding: 10px 12px;">
                    {{ $message }}
                </div>
            @enderror

            <form method="POST" action="{{ route('otp.verify') }}">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <div style="margin-bottom: 10px;">
                    <label for="code" style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">Kode OTP</label>
                    <input id="code" type="text" name="code" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required autofocus placeholder="000000" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; text-align: center; font-size: 24px; font-weight: bold; letter-spacing: 8px;">
                    @error('code')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" style="width: 100%; padding: 14px; background-color: #2563eb; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 14px;">
                    VERIFIKASI KODE
                </button>
            </form>

            <form method="POST" action="{{ route('otp.resend') }}" style="margin-top: 14px;">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" style="width: 100%; padding: 12px; background-color: #f3f4f6; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 14px;">
                    KIRIM ULANG OTP
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
