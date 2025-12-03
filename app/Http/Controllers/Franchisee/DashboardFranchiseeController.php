<?php

namespace App\Http\Controllers\Franchisee;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\InventoryBranch;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardFranchiseeController extends Controller
{
    public function index()
    {
        $franchiseeId = Auth::user()->franchisee_id;

        // Pendapatan Hari Ini
        $today = Carbon::today();
        $dailyRevenue = Sale::where('franchisee_id', $franchiseeId)
            ->whereDate('sale_date', $today)
            ->sum('total_price');

        // Total Penjualan Bulan Ini
        $monthStart = Carbon::now()->startOfMonth();
        $monthlyRevenue = Sale::where('franchisee_id', $franchiseeId)
            ->where('sale_date', '>=', $monthStart)
            ->sum('total_price');

        // Stok Bahan Baku (contoh 3 item terpenting)
        $inventory = InventoryBranch::where('franchisee_id', $franchiseeId)
            ->whereIn('item_name', ['Pisang', 'Tepung', 'Topping'])
            ->get();

        return view('franchisee.dashboard', compact('dailyRevenue', 'monthlyRevenue', 'inventory'));
    }
}