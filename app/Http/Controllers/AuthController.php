<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\loginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\AuthFormRequest;
use App\Http\Requests\Updatepassword;
use App\Http\Requests\UpdateProfileRequest;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function doLogin(loginRequest $request)
    {
        $credentials = $request->validated();
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'connexion Reussi');
        }

        return back()->withErrors([
            'email' => 'Identifiants Incorrects'
        ])->onlyInput('email');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'Vous etes deconnectes');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function doRegister(AuthFormRequest $request)
    {
        $data = $request->validated();
        $users = User::create([
            'name' => $data['name'],
            'email' => $data['email'], 
            'password'  => Hash::make($data['password'])
      ]);
      $request->session()->regenerate();
      Auth::login($users);

      return redirect()->route('events.index')->with('success', 'Inscription Reussie');
    }

    public function profile(Request $request)
    {
        $user = Auth::user();

        return view('auth.profile', compact('user'));
    }

    public function profileUpdate(UpdateProfileRequest $request)
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Profil mis a jour');
    }

    public function passwordUpdate(Updatepassword $request)
    {
        $user = $request->user();

        if(!Hash::check($request->password_ini, $user->password)){
            return back()->withErrors([
                'password_ini' => 'Ancien mot de passe incorrect',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Mot de Passe mis a jour');
    }

    public function deleteProfile(Request $request)
    {
        $user = Auth::user();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $user->delete();

        return redirect()->route('home')->with('success', 'Votre compte a été supprimé avec succès.');;
    }
}
