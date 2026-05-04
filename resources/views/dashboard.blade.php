<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard {{ auth()->user()->roleLabel() }}</h2>
                <p class="text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y H:i') }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                Kelola Akun
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                @foreach($payload['summary'] as $item)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                        <p class="text-xs uppercase tracking-wide text-gray-500">{{ $item['label'] }}</p>
                        <p class="mt-2 text-2xl font-black text-gray-800">{{ $item['value'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Akses Cepat</h3>
                <div class="flex flex-wrap gap-3">
                    @if($role === 'user')
                        <a href="{{ url('/') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Cari Tiket</a>
                        <a href="{{ route('my.bookings') }}" class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-semibold hover:bg-black">Tiket Saya</a>
                    @endif

                    @if($role === 'staff')
                        <a href="{{ route('flights.create') }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">Tambah Jadwal</a>
                        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Kelola Booking</a>
                    @endif

                    @if($role === 'hrd')
                        <a href="{{ route('hrd.index') }}" class="px-4 py-2 rounded-lg bg-purple-600 text-white text-sm font-semibold hover:bg-purple-700">Kelola Akun</a>
                    @endif

                    @if($role === 'manager')
                        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">Kontrol Booking</a>
                        <a href="{{ route('manager.report') }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">Laporan Bisnis</a>
                    @endif
                </div>
            </div>

            @if($role === 'user')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Ringkasan Booking Terbaru</h3>
                        <a href="{{ route('my.bookings') }}" class="text-sm text-blue-600 font-semibold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($payload['latestBookings'] as $booking)
                            <div class="p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $booking->flight->airline->name ?? '-' }} | {{ $booking->flight->origin ?? '-' }} -> {{ $booking->flight->destination ?? '-' }}</p>
                                    <p class="text-xs text-gray-500">{{ $booking->booking_code }} | {{ $booking->created_at?->format('d-m-Y H:i') }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $booking->status === 'paid' ? 'bg-green-100 text-green-700' : ($booking->status === 'canceled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ $booking->status }}
                                </span>
                            </div>
                        @empty
                            <p class="p-5 text-gray-500">Belum ada booking.</p>
                        @endforelse
                    </div>
                </div>
            @endif

            @if($role === 'staff')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Jadwal Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-gray-500 border-b border-gray-100">
                                <tr>
                                    <th class="py-2 text-left">Maskapai</th>
                                    <th class="py-2 text-left">Rute</th>
                                    <th class="py-2 text-left">Berangkat</th>
                                    <th class="py-2 text-left">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payload['latestFlights'] as $flight)
                                    <tr class="border-b border-gray-100">
                                        <td class="py-2">{{ $flight->airline->name ?? '-' }}</td>
                                        <td class="py-2">{{ $flight->origin }} -> {{ $flight->destination }}</td>
                                        <td class="py-2">{{ \Illuminate\Support\Carbon::parse($flight->departure_time)->format('d-m-Y H:i') }}</td>
                                        <td class="py-2 {{ $flight->stock < 10 ? 'text-red-600 font-semibold' : '' }}">{{ $flight->stock }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if($role === 'hrd')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Akun Terbaru</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($payload['latestUsers'] as $item)
                            <div class="p-4 rounded-lg border border-gray-100 bg-gray-50">
                                <p class="font-semibold text-gray-800">{{ $item->name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->email }}</p>
                                <p class="text-xs mt-2 uppercase text-blue-600 font-bold">{{ $item->role }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($role === 'manager')
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Transaksi Terbaru</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-gray-500 border-b border-gray-100">
                                <tr>
                                    <th class="py-2 text-left">Kode</th>
                                    <th class="py-2 text-left">Pelanggan</th>
                                    <th class="py-2 text-left">Rute</th>
                                    <th class="py-2 text-left">Nominal</th>
                                    <th class="py-2 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payload['latestBookings'] as $booking)
                                    <tr class="border-b border-gray-100">
                                        <td class="py-2">{{ $booking->booking_code }}</td>
                                        <td class="py-2">{{ $booking->user->name ?? '-' }}</td>
                                        <td class="py-2">{{ $booking->flight->origin ?? '-' }} -> {{ $booking->flight->destination ?? '-' }}</td>
                                        <td class="py-2">Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</td>
                                        <td class="py-2 uppercase">{{ $booking->status }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
