<div class="min-h-screen bg-gray-900 text-white">
    <!-- Main Content -->
    <div class="min-h-screen flex flex-col px-4 py-6">
        <!-- Logo/Icon -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-2xl backdrop-blur-sm border border-blue-500/30 p-4">
                <img src="{{ asset('images/GoLap-logo.svg') }}" alt="GoLap Logo" class="w-full h-auto filter brightness-0 invert">
            </div>
        </div>
        
        <!-- Welcome Text -->
        <h1 class="text-3xl font-bold text-center mb-3">
            <span class="bg-gradient-to-r from-blue-400 via-blue-500 to-indigo-500 bg-clip-text text-transparent">
                Willkommen bei GoLap
            </span>
        </h1>
        
        <p class="text-gray-300 text-center mb-8 text-sm">
            Deine Lernplattform für technische Berufe
        </p>
        
        <!-- Quick Actions -->
        <div class="flex flex-col gap-3 mb-8">
            <a href="{{ route('fresh-quiz', ['mode' => 'lernen']) }}" 
               class="w-full px-6 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg text-center flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Jetzt Lernen
            </a>
            
            <a href="{{ route('fresh-exam') }}" 
               class="w-full px-6 py-4 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg text-center flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
                Prüfung
            </a>
            
            <a href="{{ route('new-statistics') }}" 
               class="w-full px-6 py-4 bg-gray-800 hover:bg-gray-700 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg text-center flex items-center justify-center border border-gray-700/50">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Statistiken
            </a>
        </div>
        
        <!-- Quick Stats Preview -->
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-gray-800 rounded-xl p-4 text-center border border-gray-700/50">
                <div class="text-2xl font-bold text-blue-400 mb-1">
                    {{ \App\Models\Question::count() }}+
                </div>
                <div class="text-gray-400 text-xs">
                    Fragen
                </div>
            </div>
            
            <div class="bg-gray-800 rounded-xl p-4 text-center border border-gray-700/50">
                <div class="text-2xl font-bold text-green-400 mb-1">
                    {{ \App\Models\Category::count() }}
                </div>
                <div class="text-gray-400 text-xs">
                    Kategorien
                </div>
            </div>
            
            <div class="bg-gray-800 rounded-xl p-4 text-center border border-gray-700/50">
                <div class="text-2xl font-bold text-purple-400 mb-1">
                    2
                </div>
                <div class="text-gray-400 text-xs">
                    Berufsfelder
                </div>
            </div>
        </div>
    </div>
</div>
