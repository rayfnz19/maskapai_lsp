<x-guest-layout>
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #002B5B; padding: 20px; font-family: sans-serif;">
        <div style="width: 100%; max-width: 400px; background-color: #ffffff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            <h2 style="text-align: center; color: #1e3a8a; font-size: 24px; font-weight: bold; margin-bottom: 30px;">REGISTER MASKAPAI</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div style="margin-bottom: 16px;">
                    <label for="name" style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box;">
                    @error('name')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="email" style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box;">
                    @error('email')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="password" style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box;">
                    @error('password')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="password_confirmation" style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box;">
                    @error('password_confirmation')
                        <p style="color: #dc2626; font-size: 12px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" style="width: 100%; padding: 14px; background-color: #2563eb; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px;">
                    DAFTAR AKUN
                </button>

                <a href="{{ route('login') }}" style="display: block; width: 100%; padding: 14px; background-color: #f3f4f6; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-weight: bold; text-align: center; margin-top: 15px; text-decoration: none; font-size: 16px;">
                    SUDAH PUNYA AKUN
                </a>
            </form>
        </div>
    </div>
</x-guest-layout>
