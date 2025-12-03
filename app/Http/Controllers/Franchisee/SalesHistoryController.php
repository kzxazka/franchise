<?php

namespace App\Http\Controllers\Franchisee;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesHistoryController extends Controller
{
    public function index()
    {
        $sales = Sale::where('franchisee_id', Auth::user()->franchisee_id)
            ->with('items.product')
            ->latest()
            ->paginate(10);

        return view('franchisee.sales.index', compact('sales'));
    }
}