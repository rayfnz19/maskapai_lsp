<x-guest-layout>
    <div class="min-h-screen bg-slate-100 py-10 px-4">
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-sm p-7">
            <h2 class="text-2xl font-black text-slate-800">Register Akun</h2>
            <p class="text-sm text-slate-500 mt-2">Akun baru akan dibuat sebagai <span class="font-semibold">Pelanggan</span>. Role internal (staff/hrd/manager) diatur admin.</p>

            <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="mt-1 block w-full rounded-md border-gray-300">
                    @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mt-1 block w-full rounded-md border-gray-300">
                </div>

                <button type="submit" class="w-full py-3 rounded-lg bg-blue-600 text-white font-bold hover:bg-blue-700">Daftar & Kirim OTP</button>

                <a href="{{ route('login') }}" class="block w-full py-3 rounded-lg border border-gray-300 text-center font-semibold text-gray-700 hover:bg-gray-50">
                    Sudah Punya Akun
                </a>
            </form>
        </div>
    </div>
</x-guest-layout>
