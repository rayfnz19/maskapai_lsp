<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tiket Saya
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div style="background-color: #d1fae5; color: #065f46; padding: 12px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div style="background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 5px; margin-bottom: 20px; font-weight: bold;">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h3 class="text-lg font-bold">Riwayat Pemesanan</h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                        Auto-refresh status pending setiap 10 detik
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4">
                    @forelse($bookings as $b)
                        <div class="border p-5 rounded-lg flex justify-between items-center bg-gray-50 shadow-sm">
                            <div>
                                <span class="text-xs font-mono text-gray-500">KODE: {{ $b->booking_code }}</span>
                                <h4 class="text-xl font-bold text-blue-700">{{ $b->flight->airline->name }}</h4>
                                <p class="text-gray-700 font-medium">{{ $b->flight->origin }} -> {{ $b->flight->destination }}</p>
                                <p class="text-sm text-gray-500 italic">Nama Penumpang: {{ $b->passenger_name }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Midtrans Order: <span class="font-mono">{{ $b->midtrans_order_id ?? '-' }}</span>
                                </p>
                            </div>

                            <div class="text-right">
                                <span
                                    class="booking-status-badge"
                                    data-booking-id="{{ $b->id }}"
                                    data-status="{{ $b->status }}"
                                    style="
                                        padding: 4px 12px;
                                        border-radius: 999px;
                                        font-size: 12px;
                                        font-weight: bold;
                                        text-transform: uppercase;
                                        background-color: {{ $b->status === 'paid' ? '#dcfce7' : ($b->status === 'canceled' ? '#fee2e2' : '#fef3c7') }};
                                        color: {{ $b->status === 'paid' ? '#166534' : ($b->status === 'canceled' ? '#991b1b' : '#92400e') }};
                                    "
                                >
                                    {{ $b->status }}
                                </span>
                                <p class="text-xs text-gray-500 mt-2 uppercase">Midtrans: {{ $b->midtrans_status ?? '-' }}</p>
                                <p class="text-2xl font-black text-gray-800 mt-1">
                                    Rp {{ number_format((float)($b->total_amount ?? $b->flight->price), 0, ',', '.') }}
                                </p>

                                @if($b->status === 'pending')
                                    <div class="flex flex-wrap gap-2 justify-end mt-3">
                                        <button
                                            type="button"
                                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg pay-button"
                                            data-booking-id="{{ $b->id }}"
                                        >
                                            Bayar Midtrans
                                        </button>
                                        <button
                                            type="button"
                                            class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded-lg check-status-button"
                                            data-booking-id="{{ $b->id }}"
                                        >
                                            Cek Status Midtrans
                                        </button>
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

        document.querySelectorAll('.check-status-button').forEach((button) => {
            button.addEventListener('click', async () => {
                const bookingId = button.dataset.bookingId;
                if (!bookingId) return;

                button.disabled = true;
                const originalText = button.textContent;
                button.textContent = 'Checking...';

                try {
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

                if (!response.ok) {
                    return;
                }

                const payload = await response.json();
                if (!payload.bookings || !Array.isArray(payload.bookings)) {
                    return;
                }

                let hasChange = false;
                for (const booking of payload.bookings) {
                    const current = initialStatuses[String(booking.id)] ?? initialStatuses[booking.id];
                    if (!current) {
                        hasChange = true;
                        break;
                    }

                    if (current.status !== booking.status || current.midtrans_status !== booking.midtrans_status) {
                        hasChange = true;
                        break;
                    }
                }

                if (hasChange) {
                    window.location.reload();
                }
            } catch (_) {
            }
        }

        setInterval(pollBookingStatuses, 10000);
    </script>

    @if(config('services.midtrans.client_key'))
        <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            const payUrlTemplate = @json(route('bookings.pay', ['booking' => '__ID__']));

            document.querySelectorAll('.pay-button').forEach((button) => {
                button.addEventListener('click', async () => {
                    const bookingId = button.dataset.bookingId;
                    if (!bookingId) return;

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
                            onSuccess: function () {
                                window.location.reload();
                            },
                            onPending: function () {
                                window.location.reload();
                            },
                            onError: function () {
                                alert('Pembayaran gagal diproses. Coba ulangi lagi.');
                            },
                            onClose: function () {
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
