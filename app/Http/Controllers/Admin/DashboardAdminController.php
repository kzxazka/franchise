<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Sale;
use App\Models\Franchisee;
use Illuminate\Http\Request;
use Carbon\Carbon; // <-- DITAMBAH

class DashboardAdminController extends Controller
{
    /**
     * Menampilkan dashboard utama untuk Admin.
     */
    public function index()
    {
        // Tentukan awal bulan untuk filtering
        $startOfMonth = Carbon::now()->startOfMonth();

        // Mengambil data agregat (ini akan menghasilkan 0 jika tabel kosong)
        $stats = [
            // PERUBAHAN: Menghitung omzet bulanan
            'monthly_omzet' => Sale::where('sale_date', '>=', $startOfMonth)->sum('total_price'),
            
            'total_franchisee' => Franchisee::count(),
            'pending_orders' => Order::where('status', 'Pending')->count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}