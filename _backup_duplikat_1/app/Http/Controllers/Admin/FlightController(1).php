<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Models\Flight;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index()
    {
        // Kita gunakan 'with' agar relasi maskapainya ikut terbawa (Eager Loading)
        $flights = Flight::with('airline')->get();
        return view('admin.flights.index', compact('flights'));
    }

    public function create()
    {
        // Kita butuh data maskapai untuk dipilih di dropdown
        $airlines = Airline::all();
        return view('admin.flights.create', compact('airlines'));
    }

   public function store(Request $request)
{
    $request->validate([
        'airline_id' => 'required',
        'origin' => 'required',
        'destination' => 'required',
        'departure_time' => 'required',
        'arrival_time' => 'required',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
    ]);

    // GANTI baris Flight::create($request->all()); menjadi ini:
    Flight::create($request->except('_token')); 

    return redirect()->route('flights.index')->with('success', 'Jadwal berhasil ditambahkan!');
}
}