<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class OAuthService
{
    protected string $provider = 'google';

    /**
     * Redirect user to OAuth provider
     */
    public function redirect()
    {
        $previous = url()->previous();

        if (!str_contains($previous, 'auth')) {
            session()->put('url.intended', $previous);
        }

        return Socialite::driver($this->provider)->redirect();
    }

    /**
     * Handle OAuth callback
     */
    public function callback()
    {
        try {
            $oauthUser = $this->getOAuthUser();
        } catch (Throwable $e) {
            report($e);
            return redirect('/')->with('error', 'Đăng nhập Google thất bại');
        }

        $user = $this->findOrCreateUser($oauthUser);
        $this->ensureUserIsActive($user);

        // ✅ LOGIN (KHÔNG MERGE CART)
        Auth::login($user);

        return $this->redirectAfterLogin();
    }

    protected function getOAuthUser()
    {
        return Socialite::driver($this->provider)
            ->stateless()
            ->user();
    }

    protected function findOrCreateUser($oauthUser): User
    {
        $user = User::where('email', $oauthUser->getEmail())->first();

        return $user
            ? $this->updateOAuthInfo($user, $oauthUser)
            : $this->createUser($oauthUser);
    }

    protected function updateOAuthInfo(User $user, $oauthUser): User
    {
        if (!$user->provider) {
            $user->update([
                'provider'          => $this->provider,
                'provider_id'       => $oauthUser->getId(),
                'avatar'            => $user->avatar ?? $oauthUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);
        }

        return $user;
    }

    protected function createUser($oauthUser): User
    {
        return User::create([
            'name'              => $oauthUser->getName(),
            'email'             => $oauthUser->getEmail(),
            'provider'          => $this->provider,
            'provider_id'       => $oauthUser->getId(),
            'avatar'            => $oauthUser->getAvatar(),
            'email_verified_at' => now(),
            'password'          => bcrypt(str()->random(32)),
            'role'              => 'customer',
            'status'            => 'active',
        ]);
    }

    protected function ensureUserIsActive(User $user): void
    {
        if ($user->status !== 'active') {
            abort(403, 'Tài khoản đã bị khóa');
        }
    }

    protected function redirectAfterLogin()
    {
        return redirect()->intended('/');
    }
}
