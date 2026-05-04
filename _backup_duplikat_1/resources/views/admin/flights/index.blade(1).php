<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Jadwal Penerbangan
            </h2>
            <a href="{{ route('flights.create') }}" style="background-color: #10b981; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 13px;">
                + TAMBAH JADWAL
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 5px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="min-w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="border border-gray-300 px-4 py-2">Maskapai</th>
                            <th class="border border-gray-300 px-4 py-2">Rute (Asal -> Tujuan)</th>
                            <th class="border border-gray-300 px-4 py-2">Waktu Berangkat</th>
                            <th class="border border-gray-300 px-4 py-2">Harga</th>
                            <th class="border border-gray-300 px-4 py-2">Sisa Kursi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($flights as $flight)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2 font-bold">{{ $flight->airline->name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $flight->origin }} ➔ {{ $flight->destination }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-sm">{{ $flight->departure_time }}</td>
                            <td class="border border-gray-300 px-4 py-2 text-orange-600 font-bold">Rp {{ number_format($flight->price) }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $flight->stock }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>