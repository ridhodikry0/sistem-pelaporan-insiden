<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // Menampilkan seluruh laporan insiden
    public function reports()
    {
        $reports = Report::with(['user', 'handler'])
            ->latest()
            ->get();

        return view('admin.reports', compact('reports'));
    }

    // Menampilkan daftar pengguna
    public function users()
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    // Membuat akun Petugas atau Pelapor
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:petugas,pelapor',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Akun berhasil dibuat.');
    }

    // Mengubah level akses pengguna
    public function updateRole(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mengubah role akun sendiri.',
            ]);
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,petugas,pelapor',
        ]);

        $user->update([
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users')
            ->with('success', 'Hak akses pengguna berhasil diperbarui.');
    }
}