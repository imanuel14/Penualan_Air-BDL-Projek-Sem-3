<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('customer')->latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            // Ambil data produk
            $product = Product::findOrFail($request->product_id);

            // Hitung subtotal
            $subtotal = $product->price * $request->quantity;

            // Simpan ke tabel sales
            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'total' => $subtotal,
            ]);

            // Simpan ke tabel sale_items
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'subtotal' => $subtotal,
            ]);

            // *** Inilah “trigger” versi Laravel ***
            // Update stok produk langsung di controller
            $product->decrement('stock', $request->quantity);
        });

       return redirect()
    ->route('products.index')->with('info', 'Transaksi berhasil! Stok produk otomatis berkurang.');

    }

    public function edit(Sale $sale)
{
    $customers = \App\Models\Customer::all();
    $products = \App\Models\Product::all();
    $item = $sale->items->first();

    return view('sales.edit', compact('sale', 'customers', 'products', 'item'));
}
public function update(Request $request, Sale $sale)
{
    $request->validate([
        'customer_id' => 'required',
        'product_id' => 'required',
        'quantity' => 'required|integer|min:1',
    ]);

    $item = $sale->items->first();
    $product = \App\Models\Product::findOrFail($request->product_id);
    $subtotal = $product->price * $request->quantity;

    // Kembalikan stok lama
    $oldProduct = \App\Models\Product::find($item->product_id);
    $oldProduct->increment('stock', $item->quantity);

    // Update data penjualan
    $sale->update([
        'customer_id' => $request->customer_id,
        'total' => $subtotal,
    ]);

    $item->update([
        'product_id' => $request->product_id,
        'quantity' => $request->quantity,
        'price' => $product->price,
        'subtotal' => $subtotal,
    ]);

    // Kurangi stok baru
    $product->decrement('stock', $request->quantity);

    // Catat log
    \App\Models\ProductLog::create([
        'action' => 'Update Sale',
        'product_name' => $product->name,
        'stock' => $product->stock,
        'price' => $product->price,
    ]);

    return redirect()
        ->route('sales.index')
        ->with('success', 'Transaksi berhasil diperbarui dan tercatat di log aktivitas.');
}

}
