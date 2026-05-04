<x-guest-layout>
    <div class="min-h-screen bg-slate-100 py-10 px-4">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="bg-white rounded-2xl shadow-sm p-7">
                <h1 class="text-2xl font-black text-slate-800">Login Sistem Maskapai</h1>
                <p class="text-sm text-slate-500 mt-2">Masuk sesuai akun yang sudah terdaftar dan verifikasi OTP.</p>

                <div class="mt-6 space-y-3 text-sm">
                    <div class="p-3 rounded-lg bg-blue-50"><span class="font-semibold">Pelanggan</span>: cari jadwal, booking, dan bayar tiket.</div>
                    <div class="p-3 rounded-lg bg-emerald-50"><span class="font-semibold">Staff</span>: kelola maskapai, jadwal, dan monitor Midtrans.</div>
                    <div class="p-3 rounded-lg bg-amber-50"><span class="font-semibold">HRD</span>: kelola data akun/pegawai.</div>
                    <div class="p-3 rounded-lg bg-violet-50"><span class="font-semibold">Manager</span>: akses semua laporan dan kontrol penuh.</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-7">
                <h2 class="text-xl font-bold text-slate-800 mb-5">Masuk Akun</h2>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 text-red-700 p-3 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-md border-gray-300">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                        <input type="password" name="password" required class="mt-1 block w-full rounded-md border-gray-300">
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="remember" class="rounded border-gray-300">
                            <span>Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-blue-600 hover:underline">Lupa kata sandi?</a>
                        @endif
                    </div>

                    <button type="submit" class="w-full py-3 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700">Masuk</button>

                    <a href="{{ route('register') }}" class="block w-full py-3 rounded-lg border border-gray-300 text-center font-semibold text-gray-700 hover:bg-gray-50">
                        Daftar Akun Baru
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
