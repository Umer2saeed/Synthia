<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Role;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return redirect()->route('login')
                ->with('error', 'Google sign-in is not configured yet.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google OAuth callback failed', ['error' => $e->getMessage()]);

            return redirect()->route('login')
                ->with('error', 'Google sign-in was cancelled or failed. Please try again.');
        }

        $email    = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        if (! $email || ! $googleId) {
            return redirect()->route('login')
                ->with('error', 'Google did not provide a valid email address.');
        }

        // Single query: match returning Google users first, then existing email accounts.
        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->orderByRaw('google_id = ? DESC', [$googleId])
            ->first();

        if ($user) {
            if (($user->status ?? 'active') === 'suspended') {
                return redirect()->route('login')
                    ->with('error', 'Your account has been suspended. Please contact support.');
            }

            // Use forceFill so non-fillable auth columns persist reliably in one UPDATE.
            $updates = [
                'google_id'     => $googleId,
                'last_login_at' => now(),
            ];

            // Mark verified if they registered manually earlier and never verified.
            if (! $user->email_verified_at) {
                $updates['email_verified_at'] = now();
            }

            // Never overwrite a user's custom uploaded avatar.
            if (! $user->avatar && $googleUser->getAvatar()) {
                $updates['avatar'] = $googleUser->getAvatar();
            }

            $user->forceFill($updates)->save();
        } else {
            $user = new User();
            $user->forceFill([
                'name'              => $googleUser->getName() ?: Str::before($email, '@'),
                'email'             => $email,
                'google_id'         => $googleId,
                'avatar'            => $googleUser->getAvatar(),
                'password'          => bcrypt(Str::random(32)),
                'email_verified_at' => now(),
                'last_login_at'     => now(),
            ])->save();

            if (Role::where('name', 'reader')->exists()) {
                $user->assignRole('reader');
            }
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        if ($user->hasRole('reader')) {
            return redirect()->route('home')
                ->with('success', 'Welcome to ' . config('app.name', 'Synthia') . ', ' . $user->name . '!');
        }

        return redirect()->intended(route('admin.dashboard'));
    }
}
