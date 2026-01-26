<?php

namespace App\Http\Controllers;

use App\Services\OAuthService;

class AuthController extends Controller
{
    protected OAuthService $oauthService;

    public function __construct(OAuthService $oauthService)
    {
        $this->oauthService = $oauthService;
    }

    public function redirect()
    {
        if (request()->has('redirect')) {
            session()->put('login_redirect', request('redirect'));
        }

        return $this->oauthService->redirect();
    }

    public function callback()
    {
        return $this->oauthService->callback();
    }
}
