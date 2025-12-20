<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function redirectToKeycloak()
    {
        return Socialite::driver('keycloak')->redirect();
    }

    public function handleKeycloakCallback()
    {
        try {
            $kcUser = Socialite::driver('keycloak')
                ->stateless()
                ->user();

            if (!$kcUser->getEmail()) {
                throw new \Exception('Email not provided by Keycloak');
            }

            $user = User::updateOrCreate(
                ['email' => $kcUser->getEmail()],
                [
                    'name' => $kcUser->getName() ?? $kcUser->getNickname(),
                    'avatar' => $kcUser->getAvatar(),
                            'role'  => 'admin',
                ]
            );

            Auth::login($user);

            $cookieData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'token' => $kcUser->token,
                'refresh' => $kcUser->refreshToken,
                'expires' => now()->addSeconds($kcUser->expiresIn ?? 3600)->toISOString(),
                'roles' => $kcUser->user['roles'] ?? [],
            ];
            Cookie::queue(
                Cookie::make(
                    'auth_user',
                    encrypt(json_encode($cookieData)),
                    60,
                    '/',
                    null,
                    false,
                    true,
                    false,
                    'Lax'
                )
            );

            session()->forget('oauth2state');

            Log::info('User logged in via Keycloak', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return redirect()->intended('/dashboard');

        } catch (\Throwable $e) {
            Log::error('Keycloak login failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect('/login')->withErrors([
                'auth' => 'Keycloak authentication failed'
            ]);
        }
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        Cookie::queue(Cookie::forget('auth_user'));

        return redirect('/');
    }
}
