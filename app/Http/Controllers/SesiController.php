<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesiController extends Controller
{
    public function index(){
        return view('pages.login', [
            'title' => 'login'
        ]);
    }

        public function login(Request $request){
            $request->validate([
                'kode_login' => 'required',
                'password' => 'required',
            ],[
                'kode_login.required' => 'kode login wajib diisi',
                'password.required' => 'password wajib diisi' 
            ]);

            $infoLogin = [
                'kode_login' => $request->kode_login,
                'password' => $request->password
            ]; 
            if (Auth::guard('officer')->attempt($infoLogin)) {
                $request->session()->regenerate();
                return redirect()->intended('/admin/dashboard');
            }if (Auth::guard('member')->attempt($infoLogin)) {
                $request->session()->regenerate();
                return redirect()->intended('/anggota/dashboard');
            }else {
                return redirect('/login')->withErrors('kode Login dan password yang dimasukan tidak sesuai')->withInput();
            }
    }

    public function logout(Request $request) {
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/');
    }
}
