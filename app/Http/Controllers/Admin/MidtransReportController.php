<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class MidtransReportController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['user', 'flight.airline'])
            ->latest()
            ->get();

        $summary = [
            'total' => $bookings->count(),
            'paid' => $bookings->where('status', 'paid')->count(),
            'pending' => $bookings->where('status', 'pending')->count(),
            'canceled' => $bookings->where('status', 'canceled')->count(),
            'revenue_paid' => (float) $bookings->where('status', 'paid')->sum('total_amount'),
            'pending_without_order' => $bookings->where('status', 'pending')->whereNull('midtrans_order_id')->count(),
        ];

        return view('admin.midtrans-reports.index', compact('bookings', 'summary'));
    }
}
