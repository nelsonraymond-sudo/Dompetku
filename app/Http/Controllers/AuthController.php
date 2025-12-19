<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function authenticate(Request $request)
    {
        if (
            $request->email === 'admin@dompetku.com' &&
            $request->password === 'admin'
        ) {
            session(['is_logged_in' => true]);
            return redirect()->route('transaksi.index');

        }

        return back()->with('error', 'Email atau Password salah');
    }
}
