<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Penjualan Manager</h2>
            <a href="{{ route('manager.report.export') }}" class="inline-flex px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700">
                Export CSV
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Total User</p><p class="text-2xl font-black">{{ $summary['total_users'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Total Jadwal</p><p class="text-2xl font-black">{{ $summary['total_flights'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Total Booking</p><p class="text-2xl font-black">{{ $summary['total_bookings'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Revenue Paid</p><p class="text-xl font-black">Rp {{ number_format((float) $summary['revenue_paid'], 0, ',', '.') }}</p></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Top Rute Terlaris</h3>
                    <div class="space-y-2">
                        @forelse($topRoutes as $route)
                            <div class="flex justify-between p-3 rounded-lg bg-gray-50">
                                <span>{{ $route->origin }} -> {{ $route->destination }}</span>
                                <span class="font-bold">{{ $route->total_booking }} booking</span>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada data rute.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Distribusi Role Pengguna</h3>
                    <div class="space-y-2">
                        @forelse($userByRole as $row)
                            <div class="flex justify-between p-3 rounded-lg bg-gray-50">
                                <span class="uppercase">{{ $row->role }}</span>
                                <span class="font-bold">{{ $row->total }}</span>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada data role.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-5">
                <h3 class="font-semibold text-gray-800 mb-3">Transaksi Terbaru</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 border text-left">Waktu</th>
                                <th class="px-4 py-3 border text-left">Kode</th>
                                <th class="px-4 py-3 border text-left">Pelanggan</th>
                                <th class="px-4 py-3 border text-left">Rute</th>
                                <th class="px-4 py-3 border text-left">Nominal</th>
                                <th class="px-4 py-3 border text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestTransactions as $item)
                                <tr>
                                    <td class="px-4 py-3 border">{{ $item->created_at?->format('d-m-Y H:i') }}</td>
                                    <td class="px-4 py-3 border">{{ $item->booking_code }}</td>
                                    <td class="px-4 py-3 border">{{ $item->user->name ?? '-' }}</td>
                                    <td class="px-4 py-3 border">{{ $item->flight->origin ?? '-' }} -> {{ $item->flight->destination ?? '-' }}</td>
                                    <td class="px-4 py-3 border">Rp {{ number_format((float) $item->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 border uppercase font-semibold">{{ $item->status }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center border text-gray-500">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
