<?php

namespace App\Filament\Pages\Auth;

use Filament\Forms\Components\Component;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Auth\Login as BaseLogin;

class Login extends BaseLogin
{
    protected static bool $isDiscovered = false;

    protected function getEmailFormComponent(): Component
    {
        return TextInput::make('email')
            ->label('Email / NIK')
            ->placeholder('Masukkan email atau NIK')
            ->required()
            ->autocomplete('username')
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }
}
