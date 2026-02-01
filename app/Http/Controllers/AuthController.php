<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $users = [
            'ferasusanti@sadewa.com' => 'sadewa9890',
            'admin@sadewa.com'      => 'admin123',
            'kepsek@sadewa.com'     => 'kepsek123',
        ];

        if (
            isset($users[$request->email]) &&
            $users[$request->email] === $request->password
        ) {
            // setelah login berhasil, arahkan ke HOME
            return redirect()->route('home');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // 👇 INI METHOD HOME
    public function home()
    {
        return view('home');
    }
}
