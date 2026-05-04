<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard.index');
        }
        return view('auth.login')->withHeaders(['Cache-Control' => 'no-store, no-cache']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect.']);
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email ou mot de passe incorrect.']);
        }

        if (!$user->is_approved) {
            return back()->withErrors(['email' => "Votre compte n'est pas encore approuvé par l'administrateur."]);
        }

        Auth::login($user, $request->boolean('remember'));

        return redirect()->route('dashboard.index');
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'username'   => 'required|string|unique:users|max:50',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6|confirmed',
            'department' => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:20',
        ], [
            'first_name.required' => 'Le prénom est obligatoire.',
            'last_name.required'  => 'Le nom est obligatoire.',
            'username.required'   => "Le nom d'utilisateur est obligatoire.",
            'username.unique'     => "Ce nom d'utilisateur est déjà pris.",
            'email.required'      => "L'email est obligatoire.",
            'email.unique'        => 'Cet email est déjà utilisé.',
            'password.required'   => 'Le mot de passe est obligatoire.',
            'password.min'        => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed'  => 'Les mots de passe ne correspondent pas.',
        ]);

        User::create([
            'first_name'  => $request->first_name,
            'last_name'   => $request->last_name,
            'username'    => $request->username,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'department'  => $request->department,
            'phone'       => $request->phone,
            'role'        => 'employee',
            'is_approved' => false,
        ]);

        return redirect()->route('login')
            ->with('success', "Compte créé. En attente d'approbation par l'administrateur.");
    }
}