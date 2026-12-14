<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.staff-login'); // Tampilan hanya form email & password
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials + ['role' => ['admin_gudang', 'kasir', 'bos']])) {
            $role = Auth::user()->role;

            $request->session()->regenerate();

            return $role === 'kasir'
                ? redirect()->route('transaksi.index')
                : redirect()->route('gudang.index');
        }

        return back()->withErrors(['email' => 'Kredensial staf tidak valid.']);
    }
}
