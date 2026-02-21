<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index(){
        return view('home', [
            'title' => 'Perpustakaan'
        ]);
    }

    function informasi(){
        return view('informasi', [
            'title' => 'Informasi Perpustakaan'
        ]);
    }

    function layanan(){
        return view('layanan',[
            'title' => 'Layanan Perpustakan'
        ]);
    }

    function pustakawan(){
        return view('pustakawan', [
            'title' => 'Pustakawan Perpustakaan'
        ]);
    }

    function kontak(){
        return view('kontak', [
            'title' => 'Kontak'
        ]);
    }

    function login(){
        return view('pages.login', [
            'title' => 'login'
        ]);
    }
}
