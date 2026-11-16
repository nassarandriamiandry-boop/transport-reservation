<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register()
    {
        return view('pages.auth.register');
    }

    public function registerForm(RegisterRequest $request)
    {
        $request->validated();

        User::create([
            'name' => $request->name,
            'firstname' => $request->firstname,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Compte créé. Veuillez vérifier votre adresse email.');
    }
}
