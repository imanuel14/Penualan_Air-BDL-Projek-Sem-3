<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter tanggal dari input user
        $start = $request->start_date;
        $end = $request->end_date;

        // Ambil data transaksi (bisa difilter)
        $query = Sale::with('customer');

        if ($start && $end) {
            $query->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59']);
        }

        $sales = $query->latest()->get();

        // Hitung total omzet
        $totalOmzet = $sales->sum('total');

        return view('reports.index', compact('sales', 'totalOmzet', 'start', 'end'));
    }
}
