<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen Booking</h2>
            <a href="{{ route('admin.midtrans.reports') }}" class="inline-flex px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                Laporan Midtrans
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg text-sm font-semibold">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded-lg text-sm font-semibold">{{ session('error') }}</div>
            @endif

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Total</p><p class="text-2xl font-black">{{ $summary['total'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Pending</p><p class="text-2xl font-black text-yellow-600">{{ $summary['pending'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Paid</p><p class="text-2xl font-black text-green-600">{{ $summary['paid'] }}</p></div>
                <div class="bg-white p-4 rounded-lg shadow-sm"><p class="text-xs text-gray-500">Canceled</p><p class="text-2xl font-black text-red-600">{{ $summary['canceled'] }}</p></div>
            </div>

            <div class="bg-white rounded-lg shadow-sm p-5">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode booking, user, rute..." class="rounded-md border-gray-300 text-sm md:col-span-2">
                    <select name="status" class="rounded-md border-gray-300 text-sm">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected($status === 'pending')>Pending</option>
                        <option value="paid" @selected($status === 'paid')>Paid</option>
                        <option value="canceled" @selected($status === 'canceled')>Canceled</option>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-gray-800 text-white text-sm font-semibold hover:bg-black">Filter</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm border border-gray-200">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-3 border text-left">Booking</th>
                                <th class="px-4 py-3 border text-left">User</th>
                                <th class="px-4 py-3 border text-left">Rute</th>
                                <th class="px-4 py-3 border text-left">Nominal</th>
                                <th class="px-4 py-3 border text-left">Status</th>
                                <th class="px-4 py-3 border text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr>
                                    <td class="px-4 py-3 border">
                                        <p class="font-semibold">{{ $booking->booking_code }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking->created_at?->format('d-m-Y H:i') }}</p>
                                    </td>
                                    <td class="px-4 py-3 border">
                                        <p class="font-semibold">{{ $booking->user->name ?? '-' }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking->user->email ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3 border">{{ $booking->flight->origin ?? '-' }} -> {{ $booking->flight->destination ?? '-' }}</td>
                                    <td class="px-4 py-3 border">Rp {{ number_format((float) $booking->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 border">
                                        <p class="uppercase font-bold {{ $booking->status === 'paid' ? 'text-green-700' : ($booking->status === 'canceled' ? 'text-red-700' : 'text-yellow-700') }}">{{ $booking->status }}</p>
                                        <p class="text-xs text-gray-500 uppercase">{{ $booking->midtrans_status ?? '-' }}</p>
                                    </td>
                                    <td class="px-4 py-3 border">
                                        <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="rounded-md border-gray-300 text-sm">
                                                <option value="pending" @selected($booking->status === 'pending')>Pending</option>
                                                <option value="paid" @selected($booking->status === 'paid')>Paid</option>
                                                <option value="canceled" @selected($booking->status === 'canceled')>Canceled</option>
                                            </select>
                                            <button type="submit" class="px-3 py-1 rounded-md bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-8 text-center border text-gray-500">Belum ada data booking.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $bookings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>

