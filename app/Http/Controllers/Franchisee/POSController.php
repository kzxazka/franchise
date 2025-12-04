<?php

namespace App\Http\Controllers\Franchisee;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\InventoryBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class POSController extends Controller
{
    /**
     * Menampilkan halaman Point of Sale (POS).
     */
    public function index()
    {
        // Pastikan user adalah franchisee dan punya franchisee_id
        $franchiseeId = Auth::user()->franchisee_id;
        
        // 1. Ambil daftar produk
        $products = Product::all();
        
        // 2. Ambil stok bahan baku cabang (INI YANG HILANG/LUPA DIAMBIL)
        $inventory = InventoryBranch::where('franchisee_id', $franchiseeId)->get(); 

        // Pastikan kedua variabel dikirim ke view
        return view('franchisee.pos.index', compact('products', 'inventory'));
    }

    /**
     * Memproses checkout dari POS.
     */
    public function checkout(Request $request)
    {
        $franchiseeId = Auth::user()->franchisee_id;
        $cartItems = $request->input('cart_items', []);

        if (empty($cartItems)) {
            return back()->with('error', 'Keranjang belanja kosong.');
        }

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $totalItems = 0;
            $inventoryToDeduct = [];

            foreach ($cartItems as $cartItem) {
                $product = Product::find($cartItem['product_id']);
                $quantity = (int)$cartItem['quantity'];

                if (!$product || $quantity <= 0) {
                    throw new \Exception("Produk tidak valid atau kuantitas 0.");
                }

                $totalPrice += $product->price * $quantity;
                $totalItems += $quantity;

                // Logika Pengurangan Stok Bahan Baku (Asumsi 1 produk = 1 Pisang, 1 Tepung)
                $inventoryToDeduct['Pisang'] = ($inventoryToDeduct['Pisang'] ?? 0) + $quantity;
                $inventoryToDeduct['Tepung'] = ($inventoryToDeduct['Tepung'] ?? 0) + $quantity;
            }

            // 1. Cek Stok Inventory Cabang
            foreach ($inventoryToDeduct as $itemName => $requiredQuantity) {
                $inventory = InventoryBranch::where('franchisee_id', $franchiseeId)->where('item_name', $itemName)->first();
                if (!$inventory || $inventory->stock < $requiredQuantity) {
                    throw new \Exception("Stok bahan baku {$itemName} tidak cukup. Dibutuhkan: {$requiredQuantity}. Tersedia: " . ($inventory->stock ?? 0));
                }
            }

            // 2. Simpan Sales
            $sale = Sale::create([
                'franchisee_id' => $franchiseeId,
                'total_price' => $totalPrice,
                'total_items' => $totalItems,
                'sale_date' => Carbon::now(),
            ]);

            // 3. Simpan Sale Items dan Kurangi Stok Bahan Baku
            foreach ($cartItems as $cartItem) {
                $product = Product::find($cartItem['product_id']);
                $quantity = (int)$cartItem['quantity'];
                
                $sale->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ]);
            }
            
            // Kurangi Stok Inventory Branches (Automatic Flow)
            foreach ($inventoryToDeduct as $itemName => $deductQuantity) {
                InventoryBranch::where('franchisee_id', $franchiseeId)
                    ->where('item_name', $itemName)
                    ->decrement('stock', $deductQuantity);
            }

            DB::commit();
            return redirect()->route('franchise.pos.index')->with('success', 'Penjualan berhasil disimpan. Total: Rp ' . number_format($totalPrice));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }
}