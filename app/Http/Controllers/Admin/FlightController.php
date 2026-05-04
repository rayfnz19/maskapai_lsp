<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Models\Flight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlightController extends Controller
{
    public function index(): View
    {
        $flights = Flight::with('airline')->latest()->paginate(15);

        return view('admin.flights.index', compact('flights'));
    }

    public function create(): View
    {
        $airlines = Airline::orderBy('name')->get();

        return view('admin.flights.create', compact('airlines'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'airline_id' => ['required', 'exists:airlines,id'],
            'origin' => ['required', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100', 'different:origin'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        Flight::create($validated);

        return redirect()->route('flights.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Flight $flight): View
    {
        $airlines = Airline::orderBy('name')->get();

        return view('admin.flights.edit', compact('flight', 'airlines'));
    }

    public function update(Request $request, Flight $flight): RedirectResponse
    {
        $validated = $request->validate([
            'airline_id' => ['required', 'exists:airlines,id'],
            'origin' => ['required', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100', 'different:origin'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'price' => ['required', 'numeric', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $flight->update($validated);

        return redirect()->route('flights.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Flight $flight): RedirectResponse
    {
        $flight->delete();

        return redirect()->route('flights.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
