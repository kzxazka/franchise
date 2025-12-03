<?php

namespace App\Http\Controllers\Franchisee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('franchisee_id', Auth::user()->franchisee_id)->with('items')->latest()->get();
        return view('franchisee.orders.index', compact('orders'));
    }

    public function create()
    {
        // Daftar bahan baku yang bisa diorder (contoh sederhana)
        $items = [
            ['name' => 'Pisang', 'price' => 10000],
            ['name' => 'Tepung', 'price' => 8000],
            ['name' => 'Topping', 'price' => 15000],
        ];
        return view('franchisee.orders.create', compact('items'));
    }

    public function store(Request $request)
    {
        $franchiseeId = Auth::user()->franchisee_id;
        $orderItemsData = $request->input('order_items', []);

        if (empty($orderItemsData)) {
            return back()->with('error', 'Order tidak boleh kosong.');
        }

        DB::beginTransaction();
        try {
            $totalCost = 0;
            $itemsToCreate = [];

            foreach ($orderItemsData as $item) {
                $quantity = (int) $item['quantity'];
                $pricePerUnit = (int) $item['price'];

                if ($quantity > 0) {
                    $totalCost += ($quantity * $pricePerUnit);
                    $itemsToCreate[] = [
                        'item_name' => $item['name'],
                        'quantity' => $quantity,
                        'price_per_unit' => $pricePerUnit,
                    ];
                }
            }

            if ($totalCost === 0) {
                 throw new \Exception("Total order tidak valid.");
            }

            // 1. Buat Order
            $order = Order::create([
                'franchisee_id' => $franchiseeId,
                'total_cost' => $totalCost,
                'status' => 'Pending',
            ]);

            // 2. Buat Order Items
            foreach ($itemsToCreate as $itemData) {
                $order->items()->create($itemData);
            }

            DB::commit();
            return redirect()->route('franchisee.orders.index')->with('success', 'Order stok berhasil diajukan. Menunggu persetujuan Admin.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat order: ' . $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        if ($order->franchisee_id !== Auth::user()->franchisee_id) {
            abort(403);
        }
        $order->load('items');
        return view('franchisee.orders.show', compact('order'));
    }
}