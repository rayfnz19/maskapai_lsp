<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagerReportController extends Controller
{
    public function index(): View
    {
        $revenuePaid = (float) Booking::where('status', 'paid')->sum('total_amount');

        $topRoutes = Booking::query()
            ->selectRaw('flights.origin, flights.destination, COUNT(bookings.id) as total_booking')
            ->join('flights', 'flights.id', '=', 'bookings.flight_id')
            ->groupBy('flights.origin', 'flights.destination')
            ->orderByDesc('total_booking')
            ->limit(5)
            ->get();

        $userByRole = User::query()
            ->select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->orderBy('role')
            ->get();

        $latestTransactions = Booking::with(['user', 'flight.airline'])
            ->latest()
            ->take(10)
            ->get();

        $summary = [
            'total_users' => User::count(),
            'total_flights' => Flight::count(),
            'total_bookings' => Booking::count(),
            'revenue_paid' => $revenuePaid,
        ];

        return view('manager.report', compact('summary', 'topRoutes', 'userByRole', 'latestTransactions'));
    }

    public function exportTransactions(): StreamedResponse
    {
        $rows = Booking::query()
            ->with(['user', 'flight.airline'])
            ->orderByDesc('created_at')
            ->get();

        $filename = 'laporan-booking-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename=' . $filename,
        ];

        $callback = static function () use ($rows): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            fputcsv($output, [
                'Waktu',
                'Booking Code',
                'Nama User',
                'Email User',
                'Maskapai',
                'Rute',
                'Total',
                'Status Booking',
                'Status Midtrans',
            ]);

            foreach ($rows as $item) {
                fputcsv($output, [
                    (string) $item->created_at,
                    $item->booking_code,
                    $item->user->name ?? '-',
                    $item->user->email ?? '-',
                    $item->flight->airline->name ?? '-',
                    ($item->flight->origin ?? '-') . ' -> ' . ($item->flight->destination ?? '-'),
                    (float) $item->total_amount,
                    $item->status,
                    $item->midtrans_status ?? '-',
                ]);
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }
}
