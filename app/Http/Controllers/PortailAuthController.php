<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortailAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->producteur_id) {
            return redirect()->route('portail.dashboard');
        }

        return view('portail.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->producteur_id) {
                Auth::logout();
                return back()->withErrors(['email' => 'Ce compte n\'est pas associé à un producteur.']);
            }

            $request->session()->regenerate();
            return redirect()->route('portail.dashboard');
        }

        return back()->withErrors(['email' => 'Les identifiants sont incorrects.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portail.login');
    }
}
