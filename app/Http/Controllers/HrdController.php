<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class HrdController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('role')->orderBy('name')->paginate(15);

        $summary = [
            'total' => User::count(),
            'user' => User::where('role', 'user')->count(),
            'staff' => User::where('role', 'staff')->count(),
            'hrd' => User::where('role', 'hrd')->count(),
            'manager' => User::where('role', 'manager')->count(),
        ];

        return view('hrd.index', compact('users', 'summary'));
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $availableRoles = $actor->role === 'manager'
            ? ['user', 'staff', 'hrd', 'manager']
            : ['user', 'staff', 'hrd'];

        $validated = $request->validate([
            'role' => ['required', 'in:' . implode(',', $availableRoles)],
        ]);

        if ($user->id === $actor->id) {
            return back()->with('error', 'Role akun sendiri tidak boleh diubah dari menu ini.');
        }

        if ($actor->role !== 'manager' && $user->role === 'manager') {
            return back()->with('error', 'Akun manager hanya bisa diubah oleh manager.');
        }

        $user->update([
            'role' => $validated['role'],
        ]);

        return back()->with('success', 'Role akun berhasil diperbarui.');
    }

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();
        $availableRoles = $actor->role === 'manager'
            ? ['user', 'staff', 'hrd', 'manager']
            : ['user', 'staff', 'hrd'];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'role' => ['required', 'in:' . implode(',', $availableRoles)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password'] ?: 'password'),
            'email_verified_at' => now(),
        ]);

        return back()->with('success', 'Akun baru berhasil dibuat dan langsung terverifikasi OTP.');
    }
}
