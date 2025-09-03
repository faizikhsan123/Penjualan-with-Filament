<?php

namespace App\Filament\Pages\Auth;

use Filament\Pages\Page;
use Filament\Pages\Auth\Login;
use Filament\Forms\Components\TextInput;
use Illuminate\Validation\ValidationException;
use Filament\Forms\Components\Component;

// class
class LoginCustom extends Login
{

    // ini diambil dari class Login
    protected function getForms(): array
    {
        return [
            'form' => $this->form(
                $this->makeForm()
                    ->schema([
                        $this->getLoginFormComponent(), // ganti menjadi login
                        $this->getPasswordFormComponent(),
                        $this->getRememberFormComponent(),
                    ])
                    ->statePath('data'),
            ),
        ];
    }

    // ini diambil dari class login
    protected function getLoginFormComponent(): Component //ganti menjadi login
    {
        return TextInput::make('login')
            ->label(__('Nama / Email'))
            ->required()
            ->autocomplete()
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    // ini diambil dari class login
    protected function getCredentialsFromFormData(array $data): array
    {
        $login_type = filter_var($data['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name'; //ketika menginputkan email maka datanya email namun jika bukan email maka menjadi name datanya jadi name
        return [
            $login_type => $data['login'], //email atau name
            'password' => $data['password'],
        ];
    }

    // ini diambil dari class login
    protected function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            //datanya diambil dari login
            'data.login' => __('filament-panels::pages/auth/login.messages.failed'),
        ]);
    }
}
