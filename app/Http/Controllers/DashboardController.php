<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /* ================= RINGKASAN DATA ================= */
        $totalItems = Item::count();
        $totalIn    = StockIn::sum('qty');
        $totalOut   = StockOut::sum('qty');

        // Item dengan stok rendah (<= 5)
        $lowStock = Item::where('stock', '<=', 5)->get();

        /* ================= DETAIL TRANSAKSI ================= */
        // Ambil 10 transaksi terakhir untuk dashboard & PDF
        $stockIns = StockIn::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $stockOuts = StockOut::with(['item', 'user'])
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        /* ================= EXPORT PDF ================= */
        if ($request->get('export') === 'pdf') {

            $pdf = Pdf::loadView('reports.dashboard_pdf', [
                'totalItems' => $totalItems,
                'totalIn'    => $totalIn,
                'totalOut'   => $totalOut,
                'lowStock'   => $lowStock,
                'stockIns'   => $stockIns,
                'stockOuts'  => $stockOuts,
                'date'       => now()->format('d-m-Y'),
            ]);

            return $pdf->download('laporan-dashboard-manager.pdf');
        }

        /* ================= TAMPILAN DASHBOARD ================= */
        return view('dashboard', compact(
            'totalItems',
            'totalIn',
            'totalOut',
            'lowStock',
            'stockIns',
            'stockOuts'
        ));
    }
}
