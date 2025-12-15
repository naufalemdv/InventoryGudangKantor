<?php


namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
public function showLogin(){ return view('auth.login'); }
public function showRegister(){ return view('auth.register'); }


public function register(Request $r){
$r->validate([ 'name'=>'required', 'email'=>'required|email|unique:users', 'password'=>'required|min:6' ]);
$user = User::create([
'name'=>$r->name,
'email'=>$r->email,
'password'=>Hash::make($r->password),
'role'=>'manager'
]);
Auth::login($user);
return redirect()->route('dashboard');
}


public function login(Request $r){
$r->validate(['email'=>'required|email','password'=>'required']);
if(Auth::attempt($r->only('email','password'))){
$r->session()->regenerate();
return redirect()->route('dashboard');
}
return back()->withErrors(['email'=>'Login gagal']);
}


public function logout(Request $r){
Auth::logout();
$r->session()->invalidate();
$r->session()->regenerateToken();
return redirect()->route('login');
}
}