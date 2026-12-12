<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Google লগইন ব্যর্থ হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।',
            ]);
        }

        $user = User::where('google_id', $googleUser->id)->first();

        if ($user) {
            if (! $user->is_active) {
                return redirect()->route('login')->withErrors(['email' => 'আপনার একাউন্ট নিষ্ক্রিয় করা হয়েছে।']);
            }

            Auth::login($user);
            request()->session()->regenerate();

            return $this->redirectToDashboard($user);
        }

        $existingUser = User::where('email', $googleUser->email)->first();

        if ($existingUser) {
            if (! $existingUser->is_active) {
                return redirect()->route('login')->withErrors(['email' => 'আপনার একাউন্ট নিষ্ক্রিয় করা হয়েছে।']);
            }

            $existingUser->forceFill([
                'google_id' => $googleUser->id,
                'avatar' => $existingUser->avatar ?: $googleUser->avatar,
                'email_verified_at' => $existingUser->email_verified_at ?? now(),
            ])->save();

            Auth::login($existingUser);
            request()->session()->regenerate();

            return $this->redirectToDashboard($existingUser);
        }

        $user = new User([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'google_id' => $googleUser->id,
            'avatar' => $googleUser->avatar,
            'password' => bcrypt(Str::random(16)),
        ]);
        $user->email_verified_at = now();
        $user->save();

        Auth::login($user);
        request()->session()->regenerate();

        return $this->redirectToDashboard($user);
    }

    private function redirectToDashboard(User $user): RedirectResponse
    {
        if ($user->is_admin) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }
}
