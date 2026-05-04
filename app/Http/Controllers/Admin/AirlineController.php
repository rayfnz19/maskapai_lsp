<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class AirlineController extends Controller
{
    public function index(): View
    {
        $airlines = Airline::orderBy('name')->get();

        return view('admin.airlines.index', compact('airlines'));
    }

    public function create(): View
    {
        return view('admin.airlines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:10', 'unique:airlines,code'],
            'logo' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:2048'],
        ]);

        $validated['logo'] = $this->storeLogo($request);
        Airline::create($validated);

        return redirect()->route('airlines.index')->with('success', 'Maskapai berhasil ditambah.');
    }

    public function edit(Airline $airline): View
    {
        return view('admin.airlines.edit', compact('airline'));
    }

    public function update(Request $request, Airline $airline): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:10', 'unique:airlines,code,' . $airline->id],
            'logo' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:2048'],
        ]);

        $newLogo = $this->storeLogo($request);
        if ($newLogo) {
            $this->deleteLogoIfExists($airline->logo);
            $validated['logo'] = $newLogo;
        }

        $airline->update($validated);

        return redirect()->route('airlines.index')->with('success', 'Data maskapai berhasil diperbarui.');
    }

    public function destroy(Airline $airline): RedirectResponse
    {
        $this->deleteLogoIfExists($airline->logo);
        $airline->delete();

        return redirect()->route('airlines.index')->with('success', 'Maskapai berhasil dihapus.');
    }

    private function storeLogo(Request $request): ?string
    {
        if (! $request->hasFile('logo')) {
            return null;
        }

        $logoFile = $request->file('logo');
        $logoName = now()->format('YmdHis') . '_' . uniqid() . '.' . $logoFile->extension();
        $logoFile->move(public_path('logos'), $logoName);

        return $logoName;
    }

    private function deleteLogoIfExists(?string $logo): void
    {
        if (! $logo) {
            return;
        }

        $fullPath = public_path('logos/' . $logo);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
