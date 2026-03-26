<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }
    public function login()
    {
        return view('auth.login');
    }
    public function store(Request $request)
    {
        $validator=$request->validate([
            'name' => 'required | min:3 | max:20',  
            'email' => 'required|email|unique:users',
            'password' => 'required | min:6 | confirmed:confirmpassword'
        ]);
        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' =>  $request->password,
        ]);
        $message = __('dashboard.user_created', ['email' => $request->email]);
        return redirect('/login')->with('success', $message);
    }
    public function auth(Request $request){
    $credentials=$request->validate([
        'email' => ['required' , 'email'],
        'password' => ['required'],
    ]);
    if(Auth::attempt($credentials)){
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }
        
    
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    
    ])->onlyInput('email');
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    
}