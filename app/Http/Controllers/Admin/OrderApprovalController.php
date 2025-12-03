<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\InventoryBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderApprovalController extends Controller
{
    public function index()
    {
        $orders = Order::with('franchisee', 'items')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function approve(Order $order)
    {
        if ($order->status !== 'Pending') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        DB::beginTransaction();
        try {
            // 1. Update status Order
            $order->update(['status' => 'Approved']);

            // 2. Update Stok Cabang
            foreach ($order->items as $item) {
                $inventory = InventoryBranch::firstOrNew([
                    'franchisee_id' => $order->franchisee_id,
                    'item_name' => $item->item_name,
                ]);

                // Tambahkan stok
                $inventory->stock = ($inventory->stock ?? 0) + $item->quantity;
                $inventory->unit = 'pcs'; // Asumsi unit default
                $inventory->save();
            }

            // Note: Stok pusat diasumsikan tidak perlu diupdate karena pusat adalah gudang tak terbatas
            // atau jika perlu, ini adalah tempat untuk logika update stok pusat.

            DB::commit();
            return back()->with('success', 'Pesanan berhasil disetujui dan stok cabang diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui pesanan. ' . $e->getMessage());
        }
    }

    public function reject(Order $order)
    {
        if ($order->status !== 'Pending') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        $order->update(['status' => 'Rejected']);
        return back()->with('success', 'Pesanan berhasil ditolak.');
    }
}