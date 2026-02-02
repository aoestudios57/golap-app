<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginComponent extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if (Auth::attempt($credentials, $this->remember)) {
            $user = Auth::user();
            $user->last_login = now();
            $user->save();
            
            session()->regenerate();
            
            return redirect()->intended(route('home'));
        }

        $this->addError('email', 'Diese Anmeldedaten sind nicht korrekt.');
    }

    public function render()
    {
        return view('livewire.login-component')
            ->layout('layouts.auth')
            ->title('Anmeldung');
    }
}
