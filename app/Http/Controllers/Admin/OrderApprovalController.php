<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\InventoryBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderApprovalController extends Controller
{
    /**
     * Menampilkan daftar semua order stok dari franchisee.
     */
    public function index()
    {
        // Tampilkan order terbaru, diurutkan berdasarkan status Pending terlebih dahulu
        $orders = Order::with('franchisee', 'items')
                    ->orderByRaw("FIELD(status, 'Pending', 'Approved', 'Rejected')")
                    ->orderBy('created_at', 'desc')
                    ->get();
                    
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menyetujui Order dan memicu update stok cabang.
     */
    public function approve(Order $order)
    {
        if ($order->status !== 'Pending') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }

        DB::beginTransaction();
        try {
            // 1. Update status Order menjadi Approved
            $order->update(['status' => 'Approved']);

            // 2. Update Stok Cabang (Automatic Flow)
            foreach ($order->items as $item) {
                // Temukan atau buat item inventori cabang yang sesuai
                $inventory = InventoryBranch::firstOrNew([
                    'franchisee_id' => $order->franchisee_id,
                    'item_name' => $item->item_name,
                ]);

                // Tambahkan kuantitas order ke stok yang sudah ada
                $inventory->stock = ($inventory->stock ?? 0) + $item->quantity;
                $inventory->unit = $inventory->unit ?? 'pcs'; // Pertahankan unit atau set default
                $inventory->save();
            }

            // Note: Logika "update stok pusat" dapat ditambahkan di sini jika ada tabel InventoryPusat.

            DB::commit();
            return back()->with('success', "Order #{$order->id} berhasil disetujui. Stok cabang {$order->franchisee->name} diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            // Logging the exception is important here
            return back()->with('error', 'Gagal menyetujui pesanan. Error: ' . $e->getMessage());
        }
    }

    /**
     * Menolak Order.
     */
    public function reject(Order $order)
    {
        if ($order->status !== 'Pending') {
            return back()->with('error', 'Pesanan sudah diproses.');
        }
        
        $order->update(['status' => 'Rejected']);
        return back()->with('success', "Order #{$order->id} berhasil ditolak.");
    }
}