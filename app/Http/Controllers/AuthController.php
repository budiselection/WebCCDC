<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\user;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
         public function showLogin()      { return view('auth.login'); }
    public function showRegister()   { return view('auth.register'); }

    public function login(Request $r)
    {
        $r->validate(['username'=>'required','password'=>'required']);
        if (Auth::attempt($r->only('username','password'), $r->remember)) {
            return redirect()->intended('dashboard');
        }
        return back()->withErrors(['username'=>'Login gagal']);
    }

    public function register(Request $r)
    {
        $r->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|string|max:30|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'nim'      => 'nullable|unique:users,nim',
            'gender'   => 'required|in:L,P',
            'no_hp'    => 'required|string|max:15',
            'role'     => 'required|in:Mahasiswa,Alumni,Umum',
        ]);

        $user = User::create([
            'name'     => $r->name,
            'username' => $r->username,
            'email'    => $r->email,
            'password' => Hash::make($r->password),
            'nim'      => $r->nim,
            'gender'   => $r->gender,
            'no_hp'    => $r->no_hp,
            'role'     => $r->role,
        ]);

        Auth::login($user);
        return redirect('dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        return redirect('/');
    }

}