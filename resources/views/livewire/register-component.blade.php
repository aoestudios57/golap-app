<!-- Register Form Content -->
<div class="space-y-4">
    <!-- Header -->
    <div class="text-center mb-4">
        <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-green-500/20 to-emerald-600/20 rounded-xl mb-3 backdrop-blur-sm border border-green-500/30 p-2">
            <i class="fas fa-user-plus text-lg text-green-400"></i>
        </div>
        <h2 class="text-lg font-bold text-white mb-1">Konto erstellen</h2>
        <p class="text-gray-400 text-sm">Erstelle dein Konto für GoLap</p>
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

    <form class="space-y-3" wire:submit.prevent="register">
        @csrf

        <!-- Name Fields -->
        <div class="grid grid-cols-2 gap-2">
            <div class="space-y-1">
                <label for="first_name" class="block text-xs font-medium text-gray-300">Vorname</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-500" style="font-size: 10px;"></i>
                    </div>
                    <input 
                        id="first_name" 
                        name="first_name" 
                        type="text" 
                        wire:model="first_name"
                        autocomplete="given-name" 
                        required 
                        class="form-input block w-full pl-7 pr-2 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all duration-300 text-sm"
                        placeholder="Max"
                    >
                </div>
                @error('first_name')
                    <p class="mt-1 text-xs text-red-400 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1" style="font-size: 8px;"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="space-y-1">
                <label for="last_name" class="block text-xs font-medium text-gray-300">Nachname</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                        <i class="fas fa-user text-gray-500" style="font-size: 10px;"></i>
                    </div>
                    <input 
                        id="last_name" 
                        name="last_name" 
                        type="text" 
                        wire:model="last_name"
                        autocomplete="family-name" 
                        required 
                        class="form-input block w-full pl-7 pr-2 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all duration-300 text-sm"
                        placeholder="Mustermann"
                    >
                </div>
                @error('last_name')
                    <p class="mt-1 text-xs text-red-400 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1" style="font-size: 8px;"></i>
                        {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <!-- Username Field -->
        <div class="space-y-1">
            <label for="username" class="block text-xs font-medium text-gray-300">Benutzername</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                    <i class="fas fa-at text-gray-500" style="font-size: 10px;"></i>
                </div>
                <input 
                    id="username" 
                    name="username" 
                    type="text" 
                    wire:model="username"
                    autocomplete="username" 
                    required 
                    class="form-input block w-full pl-7 pr-2 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all duration-300 text-sm"
                    placeholder="maxmustermann"
                >
            </div>
            @error('username')
                <p class="mt-1 text-xs text-red-400 flex items-center">
                    <i class="fas fa-exclamation-circle mr-1" style="font-size: 8px;"></i>
                    {{ $message }}
                </p>
            @enderror
        </div>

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
                    wire:model="email"
                    autocomplete="email" 
                    required 
                    class="form-input block w-full pl-7 pr-2 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all duration-300 text-sm"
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
                    wire:model="password"
                    autocomplete="new-password" 
                    required 
                    class="form-input block w-full pl-7 pr-7 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all duration-300 text-sm"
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

        <!-- Password Confirmation Field -->
        <div class="space-y-1">
            <label for="password_confirmation" class="block text-xs font-medium text-gray-300">Passwort bestätigen</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-500" style="font-size: 10px;"></i>
                </div>
                <input 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    wire:model="password_confirmation"
                    autocomplete="new-password" 
                    required 
                    class="form-input block w-full pl-7 pr-7 py-2 rounded-lg border border-gray-700/50 bg-gray-800/30 text-white placeholder-gray-500 focus:ring-2 focus:ring-green-500/50 focus:border-green-500 transition-all duration-300 text-sm"
                    placeholder="••••••••"
                >
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center">
                    <button type="button" onclick="togglePassword('password_confirmation')" class="text-gray-500 hover:text-gray-300 focus:outline-none transition-colors">
                        <i class="fas fa-eye" style="font-size: 10px;" id="password_confirmation-toggle"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-1">
            <button 
                type="submit" 
                class="group relative w-full flex justify-center items-center py-2 px-3 rounded-lg text-white font-semibold bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500/50 focus:ring-offset-2 focus:ring-offset-gray-900 transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-xl text-sm"
                wire:loading.attr="disabled"
                wire:target="register"
            >
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <i class="fas fa-user-plus text-green-200 group-hover:text-white transition-colors" style="font-size: 10px;"></i>
                </span>
                <span wire:loading wire:target="register" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-1 h-3 w-3 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Registrieren...
                </span>
                <span wire:loading.remove wire:target="register">
                    Registrieren
                </span>
            </button>
        </div>

        <!-- Login Link -->
        <div class="text-center pt-3 border-t border-gray-700/50">
            <p class="text-xs text-gray-400">
                Bereits ein Konto? 
                <a href="{{ route('login') }}" class="text-green-400 hover:text-green-300 font-medium transition-colors duration-200 hover:underline">
                    Anmelden
                </a>
            </p>
        </div>

        <!-- Terms and Conditions -->
        <p class="text-xs text-gray-500 text-center mt-2">
            Mit der Registrierung akzeptierst du unsere 
            <a href="#" class="text-green-400 hover:text-green-300 transition-colors">AGB</a> und 
            <a href="#" class="text-green-400 hover:text-green-300 transition-colors">Datenschutz</a>.
        </p>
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
