<div class="min-h-screen relative">
    <!-- Main Content -->
    <div class="relative z-10 min-h-screen flex flex-col">
        <!-- Navigation Spacer -->
        <div class="h-16"></div>
        
        <!-- Hero Section -->
        <div class="flex-1 flex items-center justify-center px-4 py-12">
            <div class="text-center max-w-4xl mx-auto">
                <!-- Logo/Icon -->
                <div class="mb-8">
                    <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-3xl backdrop-blur-sm border border-blue-500/30 p-6 transform transition-all duration-300 hover:scale-105">
                        <img src="{{ asset('images/GoLap-logo.svg') }}" alt="GoLap Logo" class="w-full h-auto filter brightness-0 invert">
                    </div>
                </div>
                
                <!-- Welcome Text -->
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold mb-6">
                    <span class="bg-gradient-to-r from-blue-400 via-blue-500 to-indigo-500 bg-clip-text text-transparent">
                        Willkommen bei GoLap
                    </span>
                </h1>
                
                <p class="text-xl md:text-2xl text-gray-300 mb-12 max-w-2xl mx-auto leading-relaxed">
                    Deine Lernplattform für technische Berufe
                </p>
                
                <!-- Quick Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="{{ route('fresh-quiz', ['mode' => 'lernen']) }}" 
                       class="group relative w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl text-center">
                        <span class="relative z-10 flex items-center justify-center">
                            <i class="fas fa-play mr-3"></i>
                            Jetzt Lernen
                        </span>
                    </a>
                    
                    <a href="{{ route('fresh-exam') }}" 
                       class="group relative w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white font-semibold rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl text-center">
                        <span class="relative z-10 flex items-center justify-center">
                            <i class="fas fa-graduation-cap mr-3"></i>
                            Prüfung
                        </span>
                    </a>
                    
                    <a href="{{ route('new-statistics') }}" 
                       class="group relative w-full sm:w-auto px-8 py-4 glass text-white font-semibold rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl text-center border border-gray-700/50">
                        <span class="relative z-10 flex items-center justify-center">
                            <i class="fas fa-chart-bar mr-3"></i>
                            Statistiken
                        </span>
                    </a>
                </div>
                
                <!-- Quick Stats Preview -->
                <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <div class="glass rounded-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-105">
                        <div class="text-3xl font-bold text-blue-400 mb-2">
                            {{ \App\Models\Question::count() }}+
                        </div>
                        <div class="text-gray-400 text-sm">
                            Fragen verfügbar
                        </div>
                    </div>
                    
                    <div class="glass rounded-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-105">
                        <div class="text-3xl font-bold text-green-400 mb-2">
                            {{ \App\Models\Category::count() }}
                        </div>
                        <div class="text-gray-400 text-sm">
                            Kategorien
                        </div>
                    </div>
                    
                    <div class="glass rounded-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-105">
                        <div class="text-3xl font-bold text-purple-400 mb-2">
                            2
                        </div>
                        <div class="text-gray-400 text-sm">
                            Berufsfelder
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Spacer for mobile navigation -->
        <div class="h-20 lg:hidden"></div>
    </div>
</div>
