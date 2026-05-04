<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan Transaksi Midtrans
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Total Transaksi</p>
                    <p class="text-2xl font-black text-gray-800">{{ $summary['total'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Paid</p>
                    <p class="text-2xl font-black text-green-700">{{ $summary['paid'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Pending</p>
                    <p class="text-2xl font-black text-yellow-600">{{ $summary['pending'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Canceled</p>
                    <p class="text-2xl font-black text-red-700">{{ $summary['canceled'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-lg p-4">
                    <p class="text-xs text-gray-500 uppercase">Revenue Paid</p>
                    <p class="text-xl font-black text-blue-700">Rp {{ number_format($summary['revenue_paid'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100 text-left text-sm">
                                <th class="border border-gray-300 px-3 py-2">Waktu</th>
                                <th class="border border-gray-300 px-3 py-2">Order ID Midtrans</th>
                                <th class="border border-gray-300 px-3 py-2">Booking Code</th>
                                <th class="border border-gray-300 px-3 py-2">User</th>
                                <th class="border border-gray-300 px-3 py-2">Rute</th>
                                <th class="border border-gray-300 px-3 py-2">Amount</th>
                                <th class="border border-gray-300 px-3 py-2">Status Booking</th>
                                <th class="border border-gray-300 px-3 py-2">Status Midtrans</th>
                                <th class="border border-gray-300 px-3 py-2">Payment Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr class="text-sm">
                                    <td class="border border-gray-300 px-3 py-2">{{ $booking->created_at?->format('d-m-Y H:i:s') }}</td>
                                    <td class="border border-gray-300 px-3 py-2 font-mono text-xs">{{ $booking->midtrans_order_id }}</td>
                                    <td class="border border-gray-300 px-3 py-2">{{ $booking->booking_code }}</td>
                                    <td class="border border-gray-300 px-3 py-2">
                                        <div>{{ $booking->user->name ?? '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ $booking->user->email ?? '-' }}</div>
                                    </td>
                                    <td class="border border-gray-300 px-3 py-2">
                                        {{ $booking->flight->origin ?? '-' }} → {{ $booking->flight->destination ?? '-' }}
                                    </td>
                                    <td class="border border-gray-300 px-3 py-2 font-bold">
                                        Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="border border-gray-300 px-3 py-2 uppercase font-bold">{{ $booking->status }}</td>
                                    <td class="border border-gray-300 px-3 py-2 uppercase">{{ $booking->midtrans_status ?? '-' }}</td>
                                    <td class="border border-gray-300 px-3 py-2 uppercase">{{ $booking->midtrans_payment_type ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="border border-gray-300 px-3 py-8 text-center text-gray-500">
                                        Belum ada transaksi Midtrans.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

