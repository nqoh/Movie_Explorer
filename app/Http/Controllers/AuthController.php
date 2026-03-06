<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index(){
         return view('pages.auth.login');
     }
   
    public function login(Request $request){

       $request->validate([
           'email' => ['required','email'],
           'password' => ['required','min:10']
       ]);
     
        if(Auth::attempt($request->only(['email','password']), $request->remember)){
          return redirect()->intended('/');
        }
         return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
     }

     public function Logout(){
        Auth::logout();
        return redirect()->route('home');
     }
}
