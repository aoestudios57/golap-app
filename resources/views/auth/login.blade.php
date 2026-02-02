@extends('layouts.auth')

@section('title', 'Anmeldung')

@section('content')
<!-- Login Form Content -->
<div class="space-y-4">
    <!-- Header -->
    <div class="text-center mb-4">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-xl mb-3 backdrop-blur-sm border border-blue-500/30 p-2">
            <i class="fas fa-lock text-lg text-blue-400"></i>
        </div>
        <h2 class="text-lg font-bold text-white mb-1">Willkommen zurück</h2>
        <p class="text-gray-400 text-sm">Bitte melde dich an, um fortzufahren</p>
    </div>

    @if (session('status'))
        <div class="mb-3 rounded-lg bg-green-500/10 border border-green-500/30 p-2 backdrop-blur-sm">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-3 h-3 bg-green-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-white" style="font-size: 8px;"></i>
                    </div>
                </div>
                <div class="ml-2">
                    <p class="text-xs font-medium text-green-400">{{ session('status') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-3 rounded-lg bg-red-500/10 border border-red-500/30 p-2 backdrop-blur-sm">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-3 h-3 bg-red-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-white" style="font-size: 8px;"></i>
                    </div>
                </div>
                <div class="ml-2">
                    <p class="text-xs font-medium text-red-400">{{ $errors->first() }}</p>
                </div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login.post') }}" class="space-y-3">
        @csrf

        <!-- Email Field -->
        <div class="space-y-1">
            <label for="email" class="block text-xs font-medium text-gray-300">E-Mail-Adresse</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-500" style="font-size: 10px;"></i>
                </div>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    value="{{ old('email') }}"
                    autocomplete="email" 
                    required 
                    class="form-input block w-full pl-7 pr-2 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all duration-300 text-sm"
                    placeholder="deine@email.de"
                >
            </div>
            @error('email')
                <p class="mt-1 text-xs text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-1" style="font-size: 8px;"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Password Field -->
        <div class="space-y-1">
            <label for="password" class="block text-xs font-medium text-gray-300">Passwort</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-500" style="font-size: 10px;"></i>
                </div>
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    autocomplete="current-password" 
                    required 
                    class="form-input block w-full pl-7 pr-7 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all duration-300 text-sm"
                    placeholder="••••••••"
                >
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center">
                    <button type="button" onclick="togglePassword('password')" class="text-gray-500 hover:text-gray-300 focus:outline-none transition-colors">
                        <i class="fas fa-eye" style="font-size: 10px;" id="password-toggle"></i>
                    </button>
                </div>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-1" style="font-size: 8px;"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input 
                id="remember" 
                name="remember" 
                type="checkbox" 
                value="1"
                class="form-checkbox h-3 w-3 rounded border-gray-700/50 bg-gray-800/30 text-blue-600 focus:ring-2 focus:ring-blue-500/50"
                {{ old('remember') ? 'checked' : '' }}
            >
            <label for="remember" class="ml-2 block text-xs text-gray-300 cursor-pointer">
                Angemeldet bleiben
            </label>
        </div>

        <!-- Submit Button -->
        <div class="pt-1">
            <button 
                type="submit" 
                class="group relative w-full flex justify-center items-center py-2 px-3 rounded-lg text-white font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:ring-offset-2 focus:ring-offset-gray-900 transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-xl text-sm"
            >
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <i class="fas fa-sign-in-alt text-blue-200 group-hover:text-white transition-colors" style="font-size: 10px;"></i>
                </span>
                Anmelden
            </button>
        </div>

        <!-- Register Link -->
        <div class="text-center pt-3 border-t border-gray-700/50">
            <p class="text-xs text-gray-400">
                Noch kein Konto? 
                <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 font-medium transition-colors duration-200 hover:underline">
                    Jetzt registrieren
                </a>
            </p>
        </div>
    </form>
</div>

<!-- Password Toggle Script -->
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const toggle = document.getElementById(fieldId + '-toggle');
        
        if (field.type === 'password') {
            field.type = 'text';
            toggle.classList.remove('fa-eye');
            toggle.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            toggle.classList.remove('fa-eye-slash');
            toggle.classList.add('fa-eye');
        }
    }
</script>
@endsection
