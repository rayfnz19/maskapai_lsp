<x-guest-layout>
    <div style="min-height: 100vh; display: flex; align-items: center; justify-center: center; background-color: #002B5B; padding: 20px; font-family: sans-serif;">
        
        <div style="width: 100%; max-width: 400px; background-color: #ffffff; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
            
            <h2 style="text-align: center; color: #1e3a8a; font-size: 24px; font-weight: bold; margin-bottom: 30px;">LOGIN MASKAPAI</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">ID Email Maskapai</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #4b5563; margin-bottom: 8px; font-size: 14px;">Kata Sandi</label>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box;">
                </div>

                <button type="submit" style="width: 100%; padding: 14px; background-color: #2563eb; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 16px;">
                    MASUK KE SISTEM
                </button>

                <a href="{{ route('register') }}" style="display: block; width: 100%; padding: 14px; background-color: #f3f4f6; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-weight: bold; text-align: center; margin-top: 15px; text-decoration: none; font-size: 16px;">
                    DAFTAR AKUN BARU
                </a>
            </form>
        </div>
    </div>
</x-guest-layout>