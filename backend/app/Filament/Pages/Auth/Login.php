<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;

/**
 * Sign in with a plain login (for example "admin") instead of an email address.
 * The login is stored in the users.email column, so nothing else in auth changes.
 */
class Login extends BaseLogin
{
    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Login')
            ->required()
            ->maxLength(190)
            ->autocomplete('username')
            ->autofocus();
    }
}
