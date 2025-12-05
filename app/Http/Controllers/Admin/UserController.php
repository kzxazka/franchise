<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Franchisee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua user.
     */
    public function index()
    {
        $users = User::with('franchisee')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan form pembuatan user baru.
     */
    public function create()
    {
        $franchisees = Franchisee::all();
        return view('admin.users.create', compact('franchisees'));
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'franchisee'])],
            'franchisee_id' => 'nullable|required_if:role,franchisee|exists:franchisees,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'franchisee_id' => $validated['franchisee_id'],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(User $user)
    {
        $franchisees = Franchisee::all();
        return view('admin.users.edit', compact('user', 'franchisees'));
    }

    /**
     * Memperbarui user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'franchisee'])],
            'franchisee_id' => 'nullable|required_if:role,franchisee|exists:franchisees,id',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->franchisee_id = $validated['role'] === 'franchisee' ? $validated['franchisee_id'] : null;

        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Menghapus user.
     */
    public function destroy(User $user)
    {
        // Jangan biarkan user menghapus dirinya sendiri
        if (Auth::user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
    
    // Fitur Reset Password Lupa Akun Mitra (Lupa Password)
    // Admin dapat menggunakan fitur Edit di atas untuk mengatur password baru.
    // Atau bisa juga membuat method dedicated seperti ini (tapi Edit sudah cukup):
    // public function resetPassword(User $user) { ... }
}