<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengaturan Akun</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg p-5 border border-gray-100">
                <p class="text-sm text-gray-500">Akun aktif</p>
                <div class="mt-2 flex flex-col sm:flex-row sm:items-center gap-2">
                    <h3 class="text-xl font-bold text-gray-800">{{ $user->name }}</h3>
                    <span class="hidden sm:inline text-gray-300">|</span>
                    <span class="inline-flex px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs uppercase font-bold">
                        {{ $user->role }}
                    </span>
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ $user->email }}</p>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
