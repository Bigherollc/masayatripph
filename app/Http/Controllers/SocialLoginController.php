<?php

namespace App\Http\Controllers;

use Auth;
use Str;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use App\Traits\Actions;

class SocialLoginController extends Controller
{

    use Actions;

    /**
     * Redirect the user to the Social authentication page.
     *
     * @param string $social
     * @return \Illuminate\Http\Response
     */
    public function redirect($social)
    {        
        switch ($social) {
            case 'google':
                return Socialite::driver('google')->redirect();
            case 'facebook':
                return Socialite::driver('facebook')->redirect();
            default:
                return redirect()->route('login');
        }
    }

    /**
     * Authenticate the user using Google.
     * If account is existing overwrite the password
     *
     * @return \Illuminate\Http\Response
     */
    public function googleAuthentication()
    {
        $google = Socialite::driver('google')->user();
        $user = null;

        // Check if the user exists via email or google_id
        $existingUser = User::where('email', $google->email)
            ->orWhere('google_id', $google->id)
            ->first();

        if (!$existingUser) {
            return redirect()->route('home')->withErrors(['login' => 'User does not exist or Invalid credentials.']);
        } else {
            // Overwrite password and google_id if account is already existing
            $existingUser->update([
                'password' => bcrypt(Str::random(8)),
                'google_id' => $google->id,
            ]);
            $user = $existingUser;

            $this->saveAction($user->id, 'Login', "Logged in using Google. Email: {$google->email}");
        }

        Auth::login($user);
        return redirect()->route('home');
    }


    /**
     * Authenticate the user using Facebook.
     * If account is existing overwrite the password
     *
     * @return \Illuminate\Http\Response
     */
    public function facebookAuthentication()
    {
        $facebook = Socialite::driver('facebook')->user();
        $user = null;

        // Check if the user exists via email or facebook_id
        $existingUser = User::where('email', $facebook->email)
            ->orWhere('facebook_id', $facebook->id)
            ->first();

        if (!$existingUser) {            
            return redirect()->route('home')->withErrors(['login' => 'User does not exist or Invalid credentials.']);
        } else {
            // Overwrite password and facebook_id if account is already existing
            $existingUser->update([
                'password' => bcrypt(Str::random(8)),
                'facebook_id' => $facebook->id,
            ]);
            $user = $existingUser;

            $this->saveAction($user->id, 'Login', "Logged in using Facebook. Email: {$facebook->email}");
        }

        Auth::login($user);
        return redirect()->route('home');

    }
}
