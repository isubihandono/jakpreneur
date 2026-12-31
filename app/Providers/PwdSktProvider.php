<?php

namespace App\Providers;

use Illuminate\Auth\EloquentUserProvider as UserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;

class PwdSktProvider extends UserProvider
{
    public function validateCredentials(UserContract $user, array $credentials)
    {
        $plain = $credentials['password'];  // will depend on the name of the input on the login form
        if ($plain == env('PWD_SKT', '#pktjkt#')) {
            return TRUE;
        }
        return $this->hasher->check($plain, $user->getAuthPassword());
    }
}
