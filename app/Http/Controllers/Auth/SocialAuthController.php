<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function callback(string $provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Google login failed: ' . $e->getMessage());
        }

        try {
            $field = $provider . '_id';

            // Find existing user by provider ID or email
            $user = User::where($field, $socialUser->getId())->first()
                 ?? User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                if (!$user->$field) {
                    $user->update([
                        $field           => $socialUser->getId(),
                        'avatar'         => $socialUser->getAvatar(),
                        'oauth_provider' => $provider,
                    ]);
                }
            } else {
                $nameParts = explode(' ', $socialUser->getName() ?? '', 2);
                $user = User::create([
                    'name'           => $socialUser->getName() ?? $socialUser->getEmail(),
                    'first_name'     => $nameParts[0] ?? null,
                    'last_name'      => $nameParts[1] ?? null,
                    'email'          => $socialUser->getEmail(),
                    'role'           => 'member',
                    $field           => $socialUser->getId(),
                    'avatar'         => $socialUser->getAvatar(),
                    'oauth_provider' => $provider,
                    'password'       => null,
                    'profile_complete' => false,
                ]);
            }

            Auth::login($user, true);

            if (!$user->profile_complete) {
                return redirect()->route('profile.complete');
            }

            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('member.dashboard');

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login error: ' . $e->getMessage());
        }
    }
}
