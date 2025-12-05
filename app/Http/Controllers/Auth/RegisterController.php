<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\FranchiseApplication; // Import Model Aplikasi Baru
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    /**
     * Menampilkan formulir aplikasi (pendaftaran) franchise.
     */
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return $this->redirectToDashboard();
        }
        // View tidak lagi membutuhkan Franchisee data, hanya menampilkan form
        return view('auth.register'); 
    }

    /**
     * Menangani pengajuan aplikasi (menyimpan data ke DB).
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Cek di tabel aplikasi, karena akun user dibuat admin nanti
            'email' => ['required', 'string', 'email', 'max:255', 'unique:franchise_applications'], 
            'phone' => ['required', 'string', 'max:15'],
            'location_preference' => ['required', 'string', 'max:255'],
        ]);

        FranchiseApplication::create($validated);
        
        // TODO: Di sinilah notifikasi/email ke Admin bahwa ada aplikasi baru dapat dipicu.

        // Redirect ke halaman login dengan pesan sukses.
        return redirect()->route('login')->with('success', 'Aplikasi pendaftaran Anda berhasil diajukan. Admin akan menghubungi Anda dalam 1x24 jam untuk proses selanjutnya.');
    }
    
    /**
     * Helper: Redirect user ke dashboard yang sesuai.
     */
    protected function redirectToDashboard()
    {
        $user = Auth::user();
        
        // Pengecekan keamanan
        if ($user) {
            if ($user->role === 'admin') {
                return redirect('/admin/dashboard'); 
            } elseif ($user->role === 'franchisee') {
                return redirect('/franchisee/dashboard');
            }
        }
        return redirect('/');
    }
}