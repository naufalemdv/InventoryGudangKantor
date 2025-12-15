<?php


namespace App\Http\Controllers;


use App\Models\Item;
use App\Models\StockIn;
use App\Models\StockOut;


class DashboardController extends Controller
{
public function index(){
$totalItems = Item::count();
$totalIn = StockIn::sum('qty');
$totalOut = StockOut::sum('qty');
$lowStock = Item::where('stock','<=',5)->get();
return view('dashboard', compact('totalItems','totalIn','totalOut','lowStock'));
}
}