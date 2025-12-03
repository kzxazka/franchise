<?php

namespace App\Http\Controllers\Franchisee;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\InventoryBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $inventory = InventoryBranch::where('franchisee_id', Auth::user()->franchisee_id)->get();

        // Stok bahan baku yang akan dikurangi (misal per produk butuh 1 pisang, 1 tepung, 1 topping)
        // Kita hanya akan mengurangi stok di bagian checkout untuk menjaga kesederhanaan.

        return view('franchisee.pos.index', compact('products'));
    }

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
            $saleItemsData = [];
            $inventoryToDeduct = [];

            // Proses Keranjang
            foreach ($cartItems as $cartItem) {
                $product = Product::find($cartItem['product_id']);
                $quantity = (int)$cartItem['quantity'];

                if (!$product || $quantity <= 0) {
                    throw new \Exception("Produk tidak valid atau kuantitas 0.");
                }

                $subtotal = $product->price * $quantity;
                $totalPrice += $subtotal;
                $totalItems += $quantity;

                $saleItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                ];

                // Logika Pengurangan Stok Bahan Baku (Automatic Flow)
                // Asumsi: Setiap 1 produk membutuhkan 1 unit 'Pisang', 1 unit 'Tepung'
                $inventoryToDeduct['Pisang'] = ($inventoryToDeduct['Pisang'] ?? 0) + $quantity;
                $inventoryToDeduct['Tepung'] = ($inventoryToDeduct['Tepung'] ?? 0) + $quantity;
            }

            // Cek Stok Inventory
            foreach ($inventoryToDeduct as $itemName => $requiredQuantity) {
                $inventory = InventoryBranch::where('franchisee_id', $franchiseeId)->where('item_name', $itemName)->first();
                if (!$inventory || $inventory->stock < $requiredQuantity) {
                    throw new \Exception("Stok bahan baku **{$itemName}** tidak cukup. Dibutuhkan: {$requiredQuantity}. Tersedia: " . ($inventory->stock ?? 0));
                }
            }

            // 1. Simpan Sales
            $sale = Sale::create([
                'franchisee_id' => $franchiseeId,
                'total_price' => $totalPrice,
                'total_items' => $totalItems,
                'sale_date' => Carbon::now(),
            ]);

            // 2. Simpan Sale Items
            foreach ($saleItemsData as $itemData) {
                $sale->items()->create($itemData);
            }

            // 3. Kurangi Stok Inventory Branches
            foreach ($inventoryToDeduct as $itemName => $deductQuantity) {
                InventoryBranch::where('franchisee_id', $franchiseeId)
                    ->where('item_name', $itemName)
                    ->decrement('stock', $deductQuantity);
            }

            DB::commit();
            return redirect()->route('franchisee.pos.index')->with('success', 'Penjualan berhasil disimpan! Total: Rp ' . number_format($totalPrice));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Checkout gagal: ' . $e->getMessage());
        }
    }
}