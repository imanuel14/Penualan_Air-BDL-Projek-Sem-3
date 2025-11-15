<?php

namespace App\Http\Controllers;

use App\Models\ProductLog;

class ProductLogController extends Controller
{
    public function index()
    {
        $logs = ProductLog::latest()->get();
        return view('product_logs.index', compact('logs'));
    }
}
// public function index()
// {
//     $logs = \App\Models\ProductLog::latest()->get();
//     return view('product_logs.index', compact('logs'));
// }

// }