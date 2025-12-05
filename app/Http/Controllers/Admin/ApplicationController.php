<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FranchiseApplication;
use App\Models\Franchisee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    /**
     * Menampilkan daftar semua aplikasi franchise.
     */
    public function index()
    {
        $applications = FranchiseApplication::orderBy('status', 'asc')->latest()->get();
        return view('admin.applications.index', compact('applications'));
    }

    /**
     * Menampilkan detail aplikasi.
     */
    public function show(FranchiseApplication $application)
    {
        return view('admin.applications.show', compact('application'));
    }
    
    /**
     * Metode kustom: Menyetujui aplikasi dan membuat akun baru.
     * Ini adalah inti dari alur sistem baru.
     */
    public function approve(FranchiseApplication $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Aplikasi sudah diproses.');
        }

        DB::beginTransaction();
        try {
            // 1. Buat data Franchisee (Cabang Baru)
            $franchisee = Franchisee::create([
                'name' => 'Cabang ' . $application->location_preference,
                'location' => $application->location_preference,
                'phone' => $application->phone,
            ]);

            // 2. Buat Akun User (Admin membuatkan password default)
            $defaultPassword = Str::random(8); // Password sementara untuk notifikasi
            
            $user = User::create([
                'name' => $application->name,
                'email' => $application->email,
                'password' => Hash::make($defaultPassword),
                'role' => 'franchisee',
                'franchisee_id' => $franchisee->id,
                'email_verified_at' => now(),
            ]);

            // 3. Update status aplikasi
            $application->update([
                'status' => 'approved',
                'notes' => "Akun berhasil dibuat. Cabang ID: {$franchisee->id}. Password Sementara: {$defaultPassword}",
            ]);

            // TODO: Di sini adalah tempat Notifikasi Email dikirim ke $application->email 
            //       memberitahukan bahwa akun siap + password sementaranya.

            DB::commit();

            return redirect()->route('admin.applications.index')->with('success', "Aplikasi dari {$application->name} berhasil disetujui. Akun user dan cabang telah dibuat dengan password sementara: {$defaultPassword}.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui dan membuat akun: ' . $e->getMessage());
        }
    }
    
    /**
     * Metode kustom: Menolak aplikasi.
     */
    public function reject(FranchiseApplication $application, Request $request)
    {
        $request->validate(['notes' => 'required|string|min:10']);
        
        $application->update([
            'status' => 'rejected',
            'notes' => $request->notes,
        ]);
        
        return redirect()->route('admin.applications.index')->with('success', 'Aplikasi berhasil ditolak.');
    }

    // Metode update/edit/store/create/destroy lainnya tidak perlu karena hanya index/show/custom action
}