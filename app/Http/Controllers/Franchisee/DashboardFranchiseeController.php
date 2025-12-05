<?php

namespace App\Http\Controllers\Franchisee;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\InventoryBranch;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardFranchiseeController extends Controller
{
    /**
     * Menampilkan dashboard untuk Franchisee (Cabang).
     */
    public function index()
    {
        $user = Auth::user();
        $franchiseeId = $user->franchisee_id;
        
        // Cek Keamanan: Jika user Franchisee tapi belum terhubung ke cabang
        if (!$franchiseeId) {
            return view('franchise.dashboard')->with('error', 'Akun Anda belum terhubung dengan cabang yang aktif. Silakan hubungi Admin untuk aktivasi.');
        }

        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        
        // Ambil data agregat
        $stats = [
            'daily_revenue' => Sale::where('franchisee_id', $franchiseeId)->whereDate('sale_date', $today)->sum('total_price'),
            'monthly_revenue' => Sale::where('franchisee_id', $franchiseeId)->where('sale_date', '>=', $monthStart)->sum('total_price'),
        ];
        
        // Stok dan Order
        $inventory = InventoryBranch::where('franchisee_id', $franchiseeId)->get();
        $lastOrder = Order::where('franchisee_id', $franchiseeId)->latest()->first();
        
        // Menentukan Stok Pisang (Asumsi 'Pisang' adalah item kunci)
        $pisangStock = $inventory->where('item_name', 'Pisang')->first();
        $stats['stock_pisang'] = $pisangStock ? $pisangStock->stock : 0;
        
        $stats['last_order_status'] = $lastOrder ? $lastOrder->status : 'Belum Ada';
        
        // Cek Notifikasi Stok Rendah
        $lowStockItems = $inventory->filter(function ($item) {
            // Memastikan LOW_STOCK_THRESHOLD terdefinisi di model InventoryBranch
            return $item->isLow(); 
        });

        // Pastikan variabel yang dikirim ke view konsisten
        return view('franchisee.dashboard', compact('stats', 'inventory', 'lowStockItems'));
    }
}