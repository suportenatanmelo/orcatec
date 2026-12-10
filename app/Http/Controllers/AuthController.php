<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, RateLimiter};

class AuthController extends Controller
{
    public function show() { return view('login'); }

    public function login(Request $r)
    {
        $c = $r->validate(['email'=>'required|email', 'password'=>'required']);
        $key = strtolower($c['email']).'|'.$r->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) return back()->withErrors(['email'=>'Muitas tentativas. Aguarde 15 minutos.']);
        if (!Auth::attempt($c + ['active'=>true])) {
            RateLimiter::hit($key, 900);
            return back()->withErrors(['email'=>'Credenciais inválidas']);
        }
        RateLimiter::clear($key);
        $r->session()->regenerate();
        return redirect()->intended('/');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
