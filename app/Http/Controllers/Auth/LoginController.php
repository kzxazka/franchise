<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // ... (showLoginForm dan login tetap sama)
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            // Panggil fungsi redirect yang aman
            return $this->redirectToDashboard(); 
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }
    
    // ... (logout tetap sama)
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Helper: Redirect user ke dashboard yang sesuai berdasarkan role.
     * Menggunakan URL eksplisit untuk menghindari race condition saat route cache belum stabil.
     */
    protected function redirectToDashboard()
    {
        $user = Auth::user();
        
        if (! $user) {
            return redirect('/');
        }
        
        // Cek role langsung dari attribute
        if ($user->role === 'admin') {
            return redirect('/admin/dashboard'); 
        } elseif ($user->role === 'franchisee') {
            return redirect('/franchisee/dashboard');
        }
        
        return redirect('/');
    }
}