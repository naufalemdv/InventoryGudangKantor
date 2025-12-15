<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;


Route::get('/', function(){ return redirect()->route('dashboard'); });


// auth
Route::get('login', [AuthController::class,'showLogin'])->name('login');
Route::post('login', [AuthController::class,'login'])->name('login.post');
Route::get('register', [AuthController::class,'showRegister'])->name('register');
Route::post('register', [AuthController::class,'register'])->name('register.post');
Route::post('logout', [AuthController::class,'logout'])->name('logout');


Route::middleware('auth')->group(function(){
Route::get('dashboard', [DashboardController::class,'index'])->name('dashboard');


// items - admin only for create/update/delete
Route::get('items', [ItemController::class,'index'])->name('items.index');
Route::get('items/create', [ItemController::class,'create'])->name('items.create')->middleware('role:admin');
Route::post('items', [ItemController::class,'store'])->name('items.store')->middleware('role:admin');
Route::get('items/{item}/edit', [ItemController::class,'edit'])->name('items.edit')->middleware('role:admin');
Route::put('items/{item}', [ItemController::class,'update'])->name('items.update')->middleware('role:admin');
Route::delete('items/{item}', [ItemController::class,'destroy'])->name('items.destroy')->middleware('role:admin');


// stock in (admin only)
Route::get('stock-in', [StockInController::class,'index'])->name('stock_in.index');
Route::get('stock-in/create', [StockInController::class,'create'])->name('stock_in.create')->middleware('role:admin');
Route::post('stock-in', [StockInController::class,'store'])->name('stock_in.store')->middleware('role:admin');


// stock out (admin only)
Route::get('stock-out', [StockOutController::class,'index'])->name('stock_out.index');
Route::get('stock-out/create', [StockOutController::class,'create'])->name('stock_out.create')->middleware('role:admin');
Route::post('stock-out', [StockOutController::class,'store'])->name('stock_out.store')->middleware('role:admin');
});