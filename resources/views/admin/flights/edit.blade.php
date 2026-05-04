<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Jadwal Penerbangan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg">
                <form action="{{ route('flights.update', $flight) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Maskapai</label>
                            <select name="airline_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                                @foreach($airlines as $airline)
                                    <option value="{{ $airline->id }}" @selected(old('airline_id', $flight->airline_id) == $airline->id)>{{ $airline->name }} ({{ $airline->code }})</option>
                                @endforeach
                            </select>
                            @error('airline_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $flight->price) }}" class="mt-1 block w-full rounded-md border-gray-300" min="1" required>
                            @error('price')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Asal</label>
                            <input type="text" name="origin" value="{{ old('origin', $flight->origin) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @error('origin')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tujuan</label>
                            <input type="text" name="destination" value="{{ old('destination', $flight->destination) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @error('destination')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Waktu Berangkat</label>
                            <input type="datetime-local" name="departure_time" value="{{ old('departure_time', \Illuminate\Support\Carbon::parse($flight->departure_time)->format('Y-m-d\\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @error('departure_time')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Waktu Tiba</label>
                            <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time', \Illuminate\Support\Carbon::parse($flight->arrival_time)->format('Y-m-d\\TH:i')) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @error('arrival_time')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok Kursi</label>
                            <input type="number" name="stock" value="{{ old('stock', $flight->stock) }}" class="mt-1 block w-full rounded-md border-gray-300" min="0" required>
                            @error('stock')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <a href="{{ route('flights.index') }}" class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold">Batal</a>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-semibold">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
