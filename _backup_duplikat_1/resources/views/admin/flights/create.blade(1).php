<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Jadwal Penerbangan</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('flights.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Pilih Maskapai</label>
                            <select name="airline_id" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                @foreach($airlines as $airline)
                                    <option value="{{ $airline->id }}">{{ $airline->name }} ({{ $airline->code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Harga (Rp)</label>
                            <input type="number" name="price" class="block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: 750000" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Asal (Origin)</label>
                            <input type="text" name="origin" class="block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Jakarta" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Tujuan (Destination)</label>
                            <input type="text" name="destination" class="block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: Bali" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Waktu Berangkat</label>
                            <input type="datetime-local" name="departure_time" class="block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Waktu Tiba</label>
                            <input type="datetime-local" name="arrival_time" class="block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Jumlah Kursi</label>
                            <input type="number" name="stock" class="block w-full border-gray-300 rounded-md shadow-sm" placeholder="Contoh: 180" required>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-4">
    <a href="{{ route('flights.index') }}" 
       style="background-color: #6b7280; color: white; padding: 10px 20px; border-radius: 5px; border: none; font-weight: bold; text-decoration: none; display: inline-block; font-size: 14px;">
        BATAL
    </a>

    <button type="submit" 
            style="background-color: #2563eb; color: white; padding: 10px 20px; border-radius: 5px; border: none; font-weight: bold; cursor: pointer; font-size: 14px;">
        SIMPAN JADWAL SEKARANG
    </button>
</div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>