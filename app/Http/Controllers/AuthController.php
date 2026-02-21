<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class AuthController extends Controller
{
    public function redirectToGoogle(){
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(){
        $googleUser = Socialite::driver('google')->user();
        
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => bcrypt(Str::random(32)),
            ]
        );
        Auth::login($user);
        if (Auth::user()->role === null) {
            Auth::user()->assignRole('user');
            return redirect()->route('home');
        }
        if (Auth::user()->hasRole('user')) {
            return redirect()->route('home');
        }

        

        return redirect()->route('dashboard');
    }
}
