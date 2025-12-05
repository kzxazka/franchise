<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Sale;
use App\Models\Franchisee;
use App\Models\FranchiseApplication; 
use App\Models\InventoryBranch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardAdminController extends Controller
{
    /**
     * Menampilkan dashboard utama untuk Admin.
     */
    public function index()
    {
        $startOfMonth = Carbon::now()->startOfMonth();

        // Data Statistik
        $stats = [
            'monthly_omzet' => Sale::where('sale_date', '>=', $startOfMonth)->sum('total_price'),
            'total_franchisee' => Franchisee::count(),
            'pending_orders' => Order::where('status', 'Pending')->count(),
            // Panggilan ke tabel franchise_applications
            'new_applications' => FranchiseApplication::where('status', 'pending')->count(), 
        ];
        
        // Data untuk View
        $pendingApplications = FranchiseApplication::where('status', 'pending')->latest()->limit(5)->get();
        
        // EAGER LOADING KRITIKAL: Memuat relasi 'franchisee' untuk menghindari N+1 crash di view
        $lowStockBranches = InventoryBranch::where('stock', '<=', InventoryBranch::LOW_STOCK_THRESHOLD)
                                        ->with('franchisee')
                                        ->get();
        
        return view('admin.dashboard', compact('stats', 'pendingApplications', 'lowStockBranches'));
    }
}