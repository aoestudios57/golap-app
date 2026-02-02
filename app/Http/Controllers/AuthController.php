<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        
        // Debug: Log the input
        \Log::info('Login attempt for email: ' . $credentials['email']);
        \Log::info('Password provided: ' . $credentials['password']);
        
        // Debug: Check if user exists
        $user = \App\Models\User::where('email', $credentials['email'])->first();
        if (!$user) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Benutzer nicht gefunden.',
                ]);
        }
        
        // Debug: Check password
        if (!\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password_hash)) {
            \Log::info('Password check failed for user: ' . $user->email);
            \Log::info('Stored hash: ' . $user->password_hash);
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Passwort ist falsch. Versuche: password',
                ]);
        }
        
        \Log::info('Password check passed for user: ' . $user->email);
        
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            $user->last_login = now();
            $user->save();
            
            return redirect()->intended(route('home'));
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => 'Authentifizierung fehlgeschlagen.',
            ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}
