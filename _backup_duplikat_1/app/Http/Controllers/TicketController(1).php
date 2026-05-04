<?php

namespace App\Http\Controllers; // Pastikan namespace ada di baris paling atas

// 1. PASTIKAN SEMUA IMPORT INI ADA
use App\Models\Flight;  // Tambahkan ini agar Flight tidak error
use App\Models\Booking; 
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    
// ... di dalam class TicketController ...

public function index(Request $request)
{
    // Kita ambil semua jadwal penerbangan untuk ditampilkan di halaman depan
    // Kita gunakan query pencarian jika user mengetik asal/tujuan
    $query = Flight::with('airline');

    if ($request->has('origin')) {
        $query->where('origin', 'like', '%' . $request->origin . '%');
    }

    if ($request->has('destination')) {
        $query->where('destination', 'like', '%' . $request->destination . '%');
    }

    $flights = $query->get();

    return view('welcome', compact('flights'));
}

// ... fungsi book() dan myBookings() di bawahnya ...



public function book(Request $request, $id)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('info', 'Silakan login untuk memesan tiket.');
        }

        // 2. Ambil data flight berdasarkan ID
        $flight = Flight::findOrFail($id);

        // 3. Cek stok kursi
        if ($flight->stock <= 0) {
            return back()->with('error', 'Maaf, tiket sudah habis.');
        }

        // 4. Simpan ke database
        Booking::create([
            'user_id'        => Auth::id(),
            'flight_id'      => $flight->id,
            'booking_code'   => 'LSP-' . strtoupper(Str::random(6)), 
            'passenger_name' => Auth::user()->name,
            'status'         => 'pending',
            'total_amount'   => $flight->price,
        ]);

        // 5. Kurangi stok kursi secara otomatis
        $flight->decrement('stock');

        // 6. Redirect ke halaman riwayat pesanan
        return redirect()->route('my.bookings')->with('success', 'Tiket berhasil dipesan!');
    }

    public function myBookings()
    {
        // Mengambil booking milik user yang sedang login saja
        $bookings = Booking::where('user_id', Auth::id())
                    ->with(['flight.airline']) // Eager loading agar tidak berat
                    ->latest() // Menampilkan pesanan terbaru di atas
                    ->get();

        return view('bookings.index', compact('bookings'));
    }
}
