<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarController extends Controller{
    public function showDaftar(){
        return view('auth.daftar');
    }
}