<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('pages.auth.login');
    }


    public function loginForm(LoginRequest $request) {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            switch(Auth::user()->role) {
                case "USER":
                    return to_route('profil');

                case "ADMIN":
                    return to_route('admin.dashboard');
                default:
                    redirect()->intended('login');
            }

            // return redirect()->intended('app');
        }

        return back()->withErrors([
            'email' => 'Idendifiants invalide!!!',
        ])->onlyInput('email');
    }

public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('accueil')->with('success', 'Déconnexion réussie.');
}
}
