<?php


namespace App\Http\Controllers;


use App\Models\StockIn;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StockInController extends Controller
{
public function index(){
$ins = StockIn::with('item','user')->latest()->paginate(20);
return view('stock_in.index', compact('ins'));
}


public function create(){
$items = Item::all();
return view('stock_in.create', compact('items'));
}


public function store(Request $r){
$r->validate([ 'item_id'=>'required|exists:items,id', 'qty'=>'required|integer|min:1' ]);
$data = $r->only('item_id','qty','note');
$data['user_id'] = Auth::id();
StockIn::create($data);
// update stock
$item = Item::findOrFail($r->item_id);
$item->stock += $r->qty;
$item->save();
return redirect()->route('stock_in.index')->with('success','Stock masuk dicatat');
}
}