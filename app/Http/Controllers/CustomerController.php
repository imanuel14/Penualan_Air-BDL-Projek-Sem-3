<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'address' => 'nullable',
        ]);

        Customer::create($request->all());
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

   public function update(Request $request, Customer $customer)
{
    $request->validate([
        'name' => 'required',
        'phone' => 'nullable',
        'address' => 'nullable',
    ]);

    $customer->update($request->all());

    // Catat log ke product_logs (boleh pakai tabel sama)
    \App\Models\ProductLog::create([
        'action' => 'Update Customer',
        'product_name' => $customer->name,
        'stock' => 0,
        'price' => 0,
    ]);

    return redirect()
        ->route('customers.index')
        ->with('success', 'Data pelanggan berhasil diperbarui dan dicatat di log aktivitas.');
}

public function destroy($id)
{
    $customer = Customer::findOrFail($id);
    $customer->delete();

    // Trigger log jika kamu mau catat aktivitas delete
    \App\Models\ProductLog::create([
        'action' => 'Delete',
        'product_name' => 'Customer: ' . $customer->name,
        'stock' => 0,
        'price' => 0,
    ]);

    return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
}


}
