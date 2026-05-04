<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Maskapai</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <form action="{{ route('airlines.update', $airline) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Maskapai</label>
                        <input type="text" name="name" value="{{ old('name', $airline->name) }}" class="mt-1 block w-full rounded-md border-gray-300">
                        @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kode Maskapai</label>
                        <input type="text" name="code" value="{{ old('code', $airline->code) }}" class="mt-1 block w-full rounded-md border-gray-300 uppercase">
                        @error('code')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Logo Baru (opsional)</label>
                        <input type="file" name="logo" class="mt-1 block w-full text-sm text-gray-700">
                        @if($airline->logo)
                            <img src="{{ asset('logos/' . $airline->logo) }}" class="mt-3 w-20 h-12 object-contain border rounded">
                        @endif
                        @error('logo')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <a href="{{ route('airlines.index') }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold">Batal</a>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
