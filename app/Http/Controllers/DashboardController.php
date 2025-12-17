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
        $totalItems = Item::count();
        $totalIn = StockIn::sum('qty');
        $totalOut = StockOut::sum('qty');
        $lowStock = Item::where('stock', '<=', 5)->get();

        // ================= EXPORT PDF =================
        if ($request->get('export') == 'pdf') {
            $pdf = Pdf::loadView('reports.dashboard_pdf', [
                'totalItems' => $totalItems,
                'totalIn'    => $totalIn,
                'totalOut'   => $totalOut,
                'lowStock'   => $lowStock,
                'date'       => now()->format('d-m-Y')
            ]);

            return $pdf->download('laporan-dashboard-manager.pdf');
        }

        // ================= VIEW DASHBOARD =================
        return view('dashboard', compact(
            'totalItems',
            'totalIn',
            'totalOut',
            'lowStock'
        ));
    }
}
