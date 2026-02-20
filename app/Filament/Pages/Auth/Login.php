<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class Login extends BaseLogin
{
    protected function getRedirectUrl(): string
    {
        return url('/'); // setelah login sukses (opsional)
    }

    protected function getLogoutRedirectUrl(): string
    {
        return url('/'); // setelah logout
    }
}
