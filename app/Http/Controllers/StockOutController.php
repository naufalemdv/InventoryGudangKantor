<?php


namespace App\Http\Controllers;


use App\Models\StockOut;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class StockOutController extends Controller
{
public function index(){
$outs = StockOut::with('item','user')->latest()->paginate(20);
return view('stock_out.index', compact('outs'));
}


public function create(){
$items = Item::all();
return view('stock_out.create', compact('items'));
}


public function store(Request $r){
$r->validate([ 'item_id'=>'required|exists:items,id', 'qty'=>'required|integer|min:1', 'requested_by'=>'nullable|string' ]);
$item = Item::findOrFail($r->item_id);
if($item->stock < $r->qty){
return back()->withErrors(['qty'=>'Stok tidak cukup'])->withInput();
}
$data = $r->only('item_id','qty','requested_by','note');
$data['user_id'] = Auth::id();
StockOut::create($data);
// update stock
$item->stock -= $r->qty;
$item->save();
return redirect()->route('stock_out.index')->with('success','Stock keluar dicatat');
}
}