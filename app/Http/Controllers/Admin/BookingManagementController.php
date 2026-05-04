<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $query = Booking::query()
            ->with(['user', 'flight.airline'])
            ->latest();

        if (in_array($status, ['pending', 'paid', 'canceled'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('booking_code', 'like', '%' . $search . '%')
                    ->orWhere('passenger_name', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search): void {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('flight', function ($flightQuery) use ($search): void {
                        $flightQuery->where('origin', 'like', '%' . $search . '%')
                            ->orWhere('destination', 'like', '%' . $search . '%');
                    });
            });
        }

        $bookings = $query->paginate(15)->withQueryString();

        $summary = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'paid' => Booking::where('status', 'paid')->count(),
            'canceled' => Booking::where('status', 'canceled')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'summary', 'status', 'search'));
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,paid,canceled'],
        ]);

        $newStatus = $validated['status'];
        $oldStatus = (string) $booking->status;

        if ($newStatus === $oldStatus) {
            return back()->with('success', 'Status booking sudah sesuai.');
        }

        $flight = $booking->flight;

        return DB::transaction(function () use ($booking, $flight, $oldStatus, $newStatus): RedirectResponse {
            if ($newStatus === 'canceled' && $oldStatus !== 'canceled' && $flight) {
                $flight->increment('stock');
            }

            if ($oldStatus === 'canceled' && in_array($newStatus, ['pending', 'paid'], true) && $flight) {
                if ((int) $flight->stock <= 0) {
                    return back()->with('error', 'Status gagal diubah. Stok kursi sudah habis.');
                }

                $flight->decrement('stock');
            }

            $booking->forceFill([
                'status' => $newStatus,
                'midtrans_status' => $this->mapMidtransStatusFromManual($newStatus),
                'paid_at' => $newStatus === 'paid' ? now() : null,
            ])->save();

            return back()->with('success', 'Status booking berhasil diperbarui.');
        });
    }

    private function mapMidtransStatusFromManual(string $bookingStatus): string
    {
        return match ($bookingStatus) {
            'paid' => 'manual_settlement',
            'canceled' => 'manual_cancel',
            default => 'manual_pending',
        };
    }
}

