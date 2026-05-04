<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Jadwal Penerbangan</h2>
            <a href="{{ route('flights.create') }}" class="inline-flex px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-semibold hover:bg-green-700">
                + Tambah Jadwal
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm font-semibold">{{ session('success') }}</div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 border text-left">Maskapai</th>
                                <th class="px-4 py-3 border text-left">Rute</th>
                                <th class="px-4 py-3 border text-left">Departure</th>
                                <th class="px-4 py-3 border text-left">Arrival</th>
                                <th class="px-4 py-3 border text-left">Harga</th>
                                <th class="px-4 py-3 border text-left">Stok</th>
                                <th class="px-4 py-3 border text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($flights as $flight)
                                <tr>
                                    <td class="px-4 py-3 border font-semibold text-gray-800">{{ $flight->airline->name }}</td>
                                    <td class="px-4 py-3 border">{{ $flight->origin }} -> {{ $flight->destination }}</td>
                                    <td class="px-4 py-3 border">{{ \Illuminate\Support\Carbon::parse($flight->departure_time)->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3 border">{{ \Illuminate\Support\Carbon::parse($flight->arrival_time)->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3 border">Rp {{ number_format((float) $flight->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 border {{ $flight->stock < 10 ? 'text-red-600 font-semibold' : '' }}">{{ $flight->stock }}</td>
                                    <td class="px-4 py-3 border">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('flights.edit', $flight) }}" class="text-blue-600 font-semibold hover:underline">Edit</a>
                                            <form method="POST" action="{{ route('flights.destroy', $flight) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 border text-center text-gray-500">Belum ada jadwal penerbangan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $flights->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
