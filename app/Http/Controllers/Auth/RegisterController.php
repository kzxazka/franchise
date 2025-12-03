<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Franchisee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Menampilkan formulir registrasi.
     * Hanya Franchisee yang bisa mendaftar (role: franchisee).
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        $franchisees = Franchisee::all(['id', 'name']);
        return view('auth.register', compact('franchisees'));
    }

    /**
     * Menangani permintaan registrasi.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'franchisee_id' => ['required', 'exists:franchisees,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'franchisee', // Hanya Franchisee yang bisa mendaftar
            'franchisee_id' => $validated['franchisee_id'],
        ]);

        Auth::login($user);

        return $this->redirectToDashboard();
    }   
    
    /**
     * Helper: Redirect user ke dashboard yang sesuai.
     */
    protected function redirectToDashboard()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isFranchisee()) {
            return redirect()->route('franchise.dashboard');
        }
        return redirect('/');
    }
}