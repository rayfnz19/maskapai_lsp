<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tiket Saya</h2>
            <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-600">
                Auto-refresh status pending setiap 10 detik
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 font-semibold text-sm">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 font-semibold text-sm">{{ session('error') }}</div>
                @endif

                @if(!config('services.midtrans.client_key') || !config('services.midtrans.server_key'))
                    <div class="bg-yellow-100 text-yellow-800 p-3 rounded-lg mb-4 text-sm">
                        Konfigurasi Midtrans belum lengkap. Isi `MIDTRANS_CLIENT_KEY` dan `MIDTRANS_SERVER_KEY` di `.env`.
                    </div>
                @endif

                <p class="text-sm text-gray-500 mb-4">
                    Mode Midtrans: <span class="font-semibold uppercase">{{ config('services.midtrans.is_production') ? 'production' : 'sandbox' }}</span>
                </p>

                <div class="grid grid-cols-1 gap-4">
                    @forelse($bookings as $b)
                        <div class="border p-5 rounded-lg flex flex-col lg:flex-row justify-between gap-4 bg-gray-50 shadow-sm">
                            <div>
                                <span class="text-xs font-mono text-gray-500">KODE: {{ $b->booking_code }}</span>
                                <h4 class="text-xl font-bold text-blue-700">{{ $b->flight->airline->name }}</h4>
                                <p class="text-gray-700 font-medium">{{ $b->flight->origin }} -> {{ $b->flight->destination }}</p>
                                <p class="text-sm text-gray-500 italic">Nama Penumpang: {{ $b->passenger_name }}</p>
                                <p class="text-xs text-gray-500 mt-1">Midtrans Order: <span class="font-mono">{{ $b->midtrans_order_id ?? '-' }}</span></p>
                            </div>

                            <div class="text-right">
                                <span class="booking-status-badge inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase {{ $b->status === 'paid' ? 'bg-green-100 text-green-700' : ($b->status === 'canceled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ $b->status }}
                                </span>
                                <p class="text-xs text-gray-500 mt-2 uppercase">Midtrans: {{ $b->midtrans_status ?? '-' }}</p>
                                <p class="text-2xl font-black text-gray-800 mt-1">Rp {{ number_format((float)($b->total_amount ?? $b->flight->price), 0, ',', '.') }}</p>

                                @if($b->status === 'pending')
                                    <div class="flex flex-wrap gap-2 justify-end mt-3">
                                        <form method="POST" action="{{ route('bookings.cancel', $b) }}" onsubmit="return confirm('Batalkan booking ini?')">
                                            @csrf
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">
                                                Batalkan
                                            </button>
                                        </form>
                                        <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg pay-button" data-booking-id="{{ $b->id }}">
                                            {{ $b->midtrans_order_id ? 'Bayar Ulang Midtrans' : 'Bayar Midtrans' }}
                                        </button>
                                        @if($b->midtrans_order_id)
                                            <button type="button" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded-lg check-status-button" data-booking-id="{{ $b->id }}">
                                                Cek Status
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10 border-2 border-dashed rounded-lg">
                            <p class="text-gray-500 text-lg italic">Kamu belum memiliki pesanan tiket.</p>
                            <a href="{{ url('/') }}" class="text-blue-600 font-bold hover:underline">Cari Tiket Sekarang</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @php
        $initialStatuses = $bookings->mapWithKeys(function ($booking) {
            return [
                $booking->id => [
                    'status' => $booking->status,
                    'midtrans_status' => $booking->midtrans_status,
                ],
            ];
        });
    @endphp

    <script>
        const csrfToken = @json(csrf_token());
        const checkStatusUrlTemplate = @json(route('bookings.check-status', ['booking' => '__ID__']));
        const bookingStatusesUrl = @json(route('my.bookings.statuses'));
        const initialStatuses = @json($initialStatuses);

        async function syncBookingStatus(bookingId) {
            const response = await fetch(checkStatusUrlTemplate.replace('__ID__', bookingId), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });

            const payload = await response.json();
            if (!response.ok) {
                throw new Error(payload.message || 'Gagal cek status Midtrans.');
            }

            return payload;
        }

        document.querySelectorAll('.check-status-button').forEach((button) => {
            button.addEventListener('click', async () => {
                const bookingId = button.dataset.bookingId;
                if (!bookingId) return;

                button.disabled = true;
                const originalText = button.textContent;
                button.textContent = 'Checking...';

                try {
                    const payload = await syncBookingStatus(bookingId);
                    alert(payload.message || 'Status berhasil dicek.');
                    window.location.reload();
                } catch (error) {
                    alert(error.message || 'Terjadi kesalahan saat cek status.');
                } finally {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            });
        });

        async function pollBookingStatuses() {
            try {
                const response = await fetch(bookingStatusesUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    }
                });

                if (!response.ok) return;

                const payload = await response.json();
                if (!payload.bookings || !Array.isArray(payload.bookings)) return;

                const hasChange = payload.bookings.some((booking) => {
                    const current = initialStatuses[String(booking.id)] ?? initialStatuses[booking.id];
                    return !current || current.status !== booking.status || current.midtrans_status !== booking.midtrans_status;
                });

                if (hasChange) window.location.reload();
            } catch (_) {
            }
        }

        setInterval(pollBookingStatuses, 10000);
    </script>

    @if(config('services.midtrans.client_key'))
        <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            const payUrlTemplate = @json(route('bookings.pay', ['booking' => '__ID__']));

            document.querySelectorAll('.pay-button').forEach((button) => {
                button.addEventListener('click', async () => {
                    const bookingId = button.dataset.bookingId;
                    if (!bookingId) return;

                    if (typeof snap === 'undefined') {
                        alert('Snap Midtrans belum termuat. Coba refresh halaman.');
                        return;
                    }

                    button.disabled = true;
                    const originalText = button.textContent;
                    button.textContent = 'Memproses...';

                    try {
                        const response = await fetch(payUrlTemplate.replace('__ID__', bookingId), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        });

                        const payload = await response.json();
                        if (!response.ok || !payload.token) {
                            throw new Error(payload.message || 'Gagal membuat transaksi Midtrans.');
                        }

                        snap.pay(payload.token, {
                            onSuccess: async function () {
                                try { await syncBookingStatus(bookingId); } catch (_) {}
                                window.location.reload();
                            },
                            onPending: async function () {
                                try { await syncBookingStatus(bookingId); } catch (_) {}
                                window.location.reload();
                            },
                            onError: function () {
                                alert('Pembayaran gagal diproses. Coba ulangi lagi.');
                                button.disabled = false;
                                button.textContent = originalText;
                            },
                            onClose: async function () {
                                try { await syncBookingStatus(bookingId); } catch (_) {}
                                button.disabled = false;
                                button.textContent = originalText;
                            }
                        });
                    } catch (error) {
                        alert(error.message || 'Terjadi kesalahan saat membuka pembayaran.');
                        button.disabled = false;
                        button.textContent = originalText;
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
