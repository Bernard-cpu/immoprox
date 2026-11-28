<?php

namespace App\Http\Controllers;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.inscription');
    }

    public function register(RegisterRequest $request)
    {
        //1. créer l'utilisateur
        $user = User::create($request->validated());

        //2. le connecter
        Auth::login($user);
        $request->session()->regenerate();

        //3. rediriger vers l'accueil
        return redirect()->route('home');
    }

    public function showLogin()
    {
        return view('auth.connexion');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'=>['required', 'email'],
            'password'=>['required'],
        ]);

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['email'=>'Identifiants incorrects.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home'));
    }
}
