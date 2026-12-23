<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //Login
    public function index(){
        if(Auth::check()){
            return redirect()->back();
        } #jika sudah login tidak bisa ke halaman login kembali
        return view('login'); #memang belum login tampilkan halaman login
    }

    public function loginProses(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);
        if(!User::where('email',$request->email)->first()){
            return redirect()->back()->with('error','Email tidak ditemukan');
        }
        $credential = $request->only('email','password');
        $auth = Auth::attempt($credential);

        if($auth){
            return redirect('/');
        }else{
            return redirect()->back()->with('error','Password salah');
        }


    }

    public function register(){
        if(Auth::check()){
            return redirect()->back();
        } #setelah ke dashboard tidak bisa kembali ke login
        return view('register');
    }

    #proses register
    public function registerProses(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8'
        ]);

        $check = User::where('email',$request->email)->first();

        if($check){
            return redirect()->back()->with('error','Email sudah digunakan');
        }

        $hash = Hash::make($request->password);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $hash
        ]);

        if($user){
            return redirect()->route('login')->with('success','Berhasil mendaftar, silahkan login');
        }else{
            return redirect()->back()->with('error','Gagal mendaftar, silahkan coba lagi');
        }
    }

    #logout
    public function logout() {
        Auth::logout();
        return redirect('/login')->with('success','Berhasil logout');
    }
}
