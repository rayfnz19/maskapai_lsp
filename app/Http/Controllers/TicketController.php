<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $query = Flight::with('airline');

        if ($request->filled('origin')) {
            $query->where('origin', 'like', '%' . $request->string('origin') . '%');
        }

        if ($request->filled('destination')) {
            $query->where('destination', 'like', '%' . $request->string('destination') . '%');
        }

        $flights = $query->orderBy('departure_time')->get();

        return view('welcome', compact('flights'));
    }

    public function book(Request $request, int $id): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('info', 'Silakan login untuk memesan tiket.');
        }

        $flight = Flight::findOrFail($id);

        if ($flight->stock <= 0) {
            return back()->with('error', 'Maaf, tiket sudah habis.');
        }

        DB::transaction(function () use ($flight): void {
            Booking::create([
                'user_id' => Auth::id(),
                'flight_id' => $flight->id,
                'booking_code' => $this->generateBookingCode(),
                'passenger_name' => Auth::user()->name,
                'status' => 'pending',
                'total_amount' => $flight->price,
            ]);

            $flight->decrement('stock');
        });

        return redirect()->route('my.bookings')->with('success', 'Tiket berhasil dipesan!');
    }

    public function myBookings(): View
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['flight.airline'])
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    public function cancelBooking(Booking $booking): RedirectResponse
    {
        if ((int) $booking->user_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan booking ini.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya booking pending yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($booking): void {
            $booking->forceFill([
                'status' => 'canceled',
                'midtrans_status' => 'canceled_by_user',
                'midtrans_order_id' => null,
                'midtrans_snap_token' => null,
                'midtrans_redirect_url' => null,
                'midtrans_transaction_id' => null,
                'midtrans_payment_type' => null,
                'paid_at' => null,
            ])->save();

            if ($booking->flight) {
                $booking->flight()->increment('stock');
            }
        });

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    private function generateBookingCode(): string
    {
        do {
            $code = 'BK-' . now()->format('YmdHis') . '-' . random_int(100, 999);
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}
