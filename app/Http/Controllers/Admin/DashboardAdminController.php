<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Sale;
use App\Models\Franchisee;
use Illuminate\Http\Request;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Contoh statistik:
        $globalOmzet = Sale::sum('total_price');
        $totalFranchisee = Franchisee::count();
        $pendingOrders = Order::where('status', 'Pending')->count();

        // Royalti dihitung sederhana 10% dari omzet global
        $royalty = $globalOmzet * 0.10;

        return view('admin.dashboard', compact('globalOmzet', 'totalFranchisee', 'pendingOrders', 'royalty'));
    }
}