<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\ProductLog;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $product = Product::create($request->all());

        ProductLog::create([
            'action' => 'Insert',
            'product_name' => $product->name,
            'stock' => $product->stock,
            'price' => $product->price,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Update produk
public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required',
        'stock' => 'required|integer',
        'price' => 'required|numeric',
    ]);

    $product->update($request->all());

    // Catat log update produk
    \App\Models\ProductLog::create([
        'action' => 'Update',
        'product_name' => $product->name,
        'stock' => $product->stock,
        'price' => $product->price,
    ]);

    return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil diperbarui dan tercatat di log aktivitas.');
}


 // Hapus produk
public function destroy(Product $product)
{
    ProductLog::create([
        'action' => 'Delete',
        'product_name' => $product->name,
        'stock' => $product->stock,
        'price' => $product->price,
    ]);

    $product->delete();

    return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
}
}
