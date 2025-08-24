<?php

namespace App\Http\Controllers\Google;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;

class GoogleController extends Controller
{
    public function googleRedirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function googleConnexion()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            if (!$user->google_id) {
                $user->google_id = $googleUser->id;
                $user->save();
            }
        } else {
            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                //'avatar' => $googleUser->avatar,
            ]);
        }

        $tgo = $googleUser->token ;        // Token d'accès Google
        $rtgo = $googleUser->refreshToken ; // (optionnel) pour renouveler l'accès
        $ait = $googleUser->expiresIn  ;   // durée de validité du token


        $token = $user->createToken('Google_redshalk')->plainTextToken;

        $payload = urlencode(json_encode([
            'user' => $user,
            'access_token' => $token,
        ]));

        return redirect()->away("http://localhost:5173/app?data={$payload}");
    }
}
