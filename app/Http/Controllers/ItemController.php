<?php


namespace App\Http\Controllers;


use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;


class ItemController extends Controller
{
public function index(){
$items = Item::with('category')->paginate(15);
return view('items.index', compact('items'));
}


public function create(){
$categories = Category::all();
return view('items.create', compact('categories'));
}


public function store(Request $r){
$r->validate([ 'name'=>'required', 'category_id'=>'nullable|exists:categories,id', 'stock'=>'nullable|integer|min:0' ]);
Item::create($r->only('name','category_id','description','stock'));
return redirect()->route('items.index')->with('success','Item dibuat');
}


public function edit(Item $item){
$categories = Category::all();
return view('items.edit', compact('item','categories'));
}


public function update(Request $r, Item $item){
$r->validate([ 'name'=>'required', 'category_id'=>'nullable|exists:categories,id', 'stock'=>'nullable|integer|min:0' ]);
$item->update($r->only('name','category_id','description','stock'));
return redirect()->route('items.index')->with('success','Item diupdate');
}


public function destroy(Item $item){
$item->delete();
return redirect()->route('items.index')->with('success','Item dihapus');
}
}