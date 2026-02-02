<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterComponent extends Component
{
    public $email = '';
    public $username = '';
    public $first_name = '';
    public $last_name = '';
    public $password = '';
    public $password_confirmation = '';

    protected $rules = [
        'email' => 'required|email|unique:users,email',
        'username' => 'required|unique:users,username|min:3|max:50',
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'password' => 'required|min:6|confirmed',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'email' => $this->email,
            'username' => $this->username,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'password_hash' => Hash::make($this->password),
        ]);

        UserPreference::create([
            'user_id' => $user->id,
        ]);

        Auth::login($user);
        session()->regenerate();
        
        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.register-component')
            ->layout('layouts.auth')
            ->title('Registrierung');
    }
}
