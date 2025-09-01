<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function handlelogin(Request $request)
    {

        $credentials = $request->validate(
            [
                'email' => 'required|email',
                'password' => 'required',
            ],[
                'email.required' => 'Email harus diisi',
                'email.email' => 'Email harus berupa alamat email yang valid',
                'password.required' => 'Password harus diisi',
            ]);
            
            if(Auth::attempt($credentials)){
                $request->session()->regenerate();

                $user = Auth::user();
                if ($user->role === 'admin') {
                    return redirect('/dashboard');
                } elseif ($user->role === 'pimpinan') {
                    return redirect('/dashboard-pimpinan');
                }
                // Jika role lain, bisa tambahkan else di sini
                return redirect('/');
            }

            return back()->withErrors(['email'=> 'kredensial tidak tidak sesuai dengan data yang ada'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
