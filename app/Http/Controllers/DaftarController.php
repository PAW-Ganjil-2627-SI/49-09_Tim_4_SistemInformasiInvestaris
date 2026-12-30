<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DaftarController extends Controller{
    public function showDaftar(){
        return view('auth.daftar');
    }

    public function daftar(Request $request){
        $validasi = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'unique:users,email'],
            'password' => ['required', 'min:8']
        ],[
            'email.unique' => 'Email sudah terdaftar'
        ]);

        User::create([
            'name' => $validasi['name'],
            'email' => $validasi['email'],
            'password' => Hash::make($validasi['password']),
            'role' => User::ROLE_USER,
            'email_verified_at' => now()
        ]);
            return redirect()->route('login')->with('sukses','Registrasi berhasil');
    }
}