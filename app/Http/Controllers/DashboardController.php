<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $payload = match ($user->role) {
            'staff' => $this->staffPayload(),
            'hrd' => $this->hrdPayload(),
            'manager' => $this->managerPayload(),
            default => $this->userPayload($user->id),
        };

        return view('dashboard', [
            'role' => $user->role,
            'payload' => $payload,
        ]);
    }

    private function userPayload(int $userId): array
    {
        $baseQuery = Booking::where('user_id', $userId);

        return [
            'summary' => [
                ['label' => 'Total Booking', 'value' => $baseQuery->count()],
                ['label' => 'Sudah Dibayar', 'value' => (clone $baseQuery)->where('status', 'paid')->count()],
                ['label' => 'Menunggu Pembayaran', 'value' => (clone $baseQuery)->where('status', 'pending')->count()],
            ],
            'latestBookings' => $baseQuery
                ->with(['flight.airline'])
                ->latest()
                ->take(5)
                ->get(),
        ];
    }

    private function staffPayload(): array
    {
        $today = now()->toDateString();

        return [
            'summary' => [
                ['label' => 'Maskapai Aktif', 'value' => Airline::count()],
                ['label' => 'Jadwal Tersedia', 'value' => Flight::count()],
                ['label' => 'Booking Hari Ini', 'value' => Booking::whereDate('created_at', $today)->count()],
                ['label' => 'Kursi Menipis (< 10)', 'value' => Flight::where('stock', '<', 10)->count()],
            ],
            'latestFlights' => Flight::with('airline')->latest()->take(6)->get(),
        ];
    }

    private function hrdPayload(): array
    {
        $roles = ['user', 'staff', 'hrd', 'manager'];
        $roleCounts = [];

        foreach ($roles as $role) {
            $roleCounts[$role] = User::where('role', $role)->count();
        }

        return [
            'summary' => [
                ['label' => 'Total Akun', 'value' => array_sum($roleCounts)],
                ['label' => 'Staff Operasional', 'value' => $roleCounts['staff']],
                ['label' => 'Tim HRD', 'value' => $roleCounts['hrd']],
                ['label' => 'Manager', 'value' => $roleCounts['manager']],
            ],
            'latestUsers' => User::latest()->take(8)->get(['name', 'email', 'role', 'created_at']),
        ];
    }

    private function managerPayload(): array
    {
        $paidBookings = Booking::where('status', 'paid');

        return [
            'summary' => [
                ['label' => 'Total Booking', 'value' => Booking::count()],
                ['label' => 'Booking Paid', 'value' => (clone $paidBookings)->count()],
                ['label' => 'Revenue Paid', 'value' => 'Rp ' . number_format((float) (clone $paidBookings)->sum('total_amount'), 0, ',', '.')],
                ['label' => 'Total Pengguna', 'value' => User::count()],
            ],
            'latestBookings' => Booking::with(['user', 'flight.airline'])->latest()->take(8)->get(),
        ];
    }
}
