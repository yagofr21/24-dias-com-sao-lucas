<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public function login(): void
    {
        $this->validate(['email' => ['required', 'email', 'max:254'], 'password' => ['required', 'string', 'max:512']]);
        $key = 'admin-login:'.hash('sha256', Str::lower(trim($this->email)).'|'.request()->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Muitas tentativas. Aguarde um minuto e tente novamente.');

            return;
        }
        RateLimiter::hit($key, 60);
        if (! Auth::attempt(['email' => Str::lower(trim($this->email)), 'password' => $this->password, 'is_admin' => true])) {
            $this->reset('password');
            $this->addError('email', 'Não foi possível entrar. Confira o e-mail e a senha.');

            return;
        }
        RateLimiter::clear($key);
        session()->regenerate();
        $this->redirect('/admin');
    }

    public function render()
    {
        return view('livewire.admin.login');
    }
}
