<div class="bg-gray-900 text-white min-h-screen pb-24">
    <!-- Header -->
    <header class="bg-gray-800 border-b border-gray-700 sticky top-0 z-40">
        <div class="px-4 py-3">
            <div class="flex justify-between items-center mb-3">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="mr-3 p-2 rounded-lg bg-gray-700 hover:bg-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <h1 class="text-lg font-bold">Statistiken</h1>
                </div>
            </div>
            
            <!-- Mobile Filters -->
            <div class="space-y-2">
                <!-- Period Filter -->
                <div class="flex gap-2 overflow-x-auto pb-2">
                    <button wire:click="$set('selectedPeriod', 'week')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedPeriod === 'week') bg-blue-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Woche
                    </button>
                    <button wire:click="$set('selectedPeriod', 'month')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedPeriod === 'month') bg-blue-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Monat
                    </button>
                    <button wire:click="$set('selectedPeriod', 'quarter')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedPeriod === 'quarter') bg-blue-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Quartal
                    </button>
                    <button wire:click="$set('selectedPeriod', 'year')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedPeriod === 'year') bg-blue-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Jahr
                    </button>
                </div>
                
                <!-- Career Filter -->
                <div class="flex gap-2 overflow-x-auto pb-2">
                    <button wire:click="$set('selectedCareer', 'all')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedCareer === 'all') bg-purple-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Alle
                    </button>
                    <button wire:click="$set('selectedCareer', 'betriebstechnik')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedCareer === 'betriebstechnik') bg-purple-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Betriebstechnik
                    </button>
                    <button wire:click="$set('selectedCareer', 'applikationsentwicklung')" 
                            class="px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap
                                   @if($selectedCareer === 'applikationsentwicklung') bg-purple-600 text-white
                                   @else bg-gray-700 text-gray-300 hover:bg-gray-600 @endif">
                        Anwendungsentwicklung
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 py-4">
        <!-- Overview Cards -->
        <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-gradient-to-br from-blue-600/20 to-blue-800/20 rounded-xl p-4 border border-blue-500/30">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-blue-500/20 rounded-lg">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold">{{ $stats['total_sessions'] ?? 0 }}</div>
                <div class="text-xs text-gray-400">Sessions</div>
            </div>
            
            <div class="bg-gradient-to-br from-green-600/20 to-green-800/20 rounded-xl p-4 border border-green-500/30">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-green-500/20 rounded-lg">
                        <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold">{{ $stats['correct_answers'] ?? 0 }}</div>
                <div class="text-xs text-gray-400">Richtig</div>
            </div>
            
            <div class="bg-gradient-to-br from-yellow-600/20 to-yellow-800/20 rounded-xl p-4 border border-yellow-500/30">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-yellow-500/20 rounded-lg">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold">{{ $stats['average_score'] ?? 0 }}%</div>
                <div class="text-xs text-gray-400">Ø-Score</div>
            </div>
            
            <div class="bg-gradient-to-br from-purple-600/20 to-purple-800/20 rounded-xl p-4 border border-purple-500/30">
                <div class="flex items-center justify-between mb-2">
                    <div class="p-2 bg-purple-500/20 rounded-lg">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-bold">{{ $stats['total_time'] ?? 0 }}m</div>
                <div class="text-xs text-gray-400">Zeit</div>
            </div>
        </div>

        <!-- Progress Chart -->
        @if(!empty($progressData))
        <div class="bg-gray-800 rounded-xl p-4 mb-6">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Fortschritt
            </h2>
            <div class="space-y-3">
                @foreach($progressData as $data)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-400">{{ $data['date'] }}</span>
                        <span class="font-medium">{{ $data['score'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full transition-all duration-500" 
                             style="width: {{ $data['score'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Best Scores -->
        @if(!empty($bestScores))
        <div class="bg-gray-800 rounded-xl p-4 mb-6">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
                Bestleistungen
            </h2>
            <div class="space-y-2">
                @foreach($bestScores as $career => $score)
                <div class="flex items-center justify-between p-3 bg-gray-700/50 rounded-lg">
                    <div>
                        <div class="font-medium capitalize">{{ $career }}</div>
                        <div class="text-xs text-gray-400">Höchste Punktzahl</div>
                    </div>
                    <div class="text-xl font-bold {{ $score >= 90 ? 'text-green-400' : ($score >= 70 ? 'text-yellow-400' : 'text-red-400') }}">
                        {{ $score }}%
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Sessions -->
        @if(!empty($recentSessions))
        <div class="bg-gray-800 rounded-xl p-4">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Letzte Sessions
            </h2>
            <div class="space-y-2">
                @foreach($recentSessions as $session)
                <div class="flex items-center justify-between p-3 bg-gray-700/50 rounded-lg">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-medium capitalize text-sm">{{ $session->beruf }}</div>
                                <div class="text-xs text-gray-400">{{ $session->session_type === 'pruefung' ? 'Prüfung' : 'Lernen' }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold {{ $session->score_percentage >= 90 ? 'text-green-400' : ($session->score_percentage >= 70 ? 'text-yellow-400' : 'text-red-400') }}">
                                    {{ $session->score_percentage }}%
                                </div>
                                <div class="text-xs text-gray-400">{{ $session->correct_answers }}/{{ $session->total_questions }}</div>
                            </div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ \Carbon\Carbon::parse($session->completed_at)->format('d.m.Y H:i') }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Category Stats -->
        @if(!empty($categoryStats))
        <div class="bg-gray-800 rounded-xl p-4 mt-6">
            <h2 class="text-lg font-bold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Kategorien
            </h2>
            <div class="grid grid-cols-1 gap-2">
                @foreach($categoryStats as $category)
                <div class="flex items-center justify-between p-3 bg-gray-700/50 rounded-lg">
                    <div>
                        <div class="font-medium text-sm">{{ $category['name'] }}</div>
                        <div class="text-xs text-gray-400 capitalize">{{ $category['beruf'] }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-blue-400">{{ $category['correct_answers'] }}/{{ $category['total_answers'] }}</div>
                        <div class="text-xs text-gray-400">{{ round($category['accuracy'], 1) }}%</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </main>
</div>
