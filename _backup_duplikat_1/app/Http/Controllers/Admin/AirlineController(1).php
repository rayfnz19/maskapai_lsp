<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;

class AirlineController extends Controller
{
    public function index() {
        $airlines = Airline::all();
        return view('admin.airlines.index', compact('airlines'));
    }

    public function create() {
        return view('admin.airlines.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'logo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $logoName = null;
        if($request->hasFile('logo')){
            $logoName = time().'.'.$request->logo->extension();
            $request->logo->move(public_path('logos'), $logoName);
        }

        Airline::create([
            'name' => $request->name,
            'code' => $request->code,
            'logo' => $logoName,
        ]);

        return redirect()->route('airlines.index')->with('success', 'Maskapai berhasil ditambah!');
    }
}