<div class="min-h-screen bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 text-white">
    <!-- Header -->
    <header class="fixed top-0 left-0 right-0 bg-black/30 backdrop-blur-md border-b border-white/10 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="mr-4 p-2 rounded-lg bg-white/10 hover:bg-white/20 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <h1 class="text-xl font-bold">Statistiken</h1>
                </div>
                
                <!-- Filters -->
                <div class="flex items-center space-x-4">
                    <select wire:model.live="selectedPeriod" 
                            class="bg-white/10 border border-white/20 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-white/40">
                        <option value="week">Letzte Woche</option>
                        <option value="month">Letzter Monat</option>
                        <option value="quarter">Letztes Quartal</option>
                        <option value="year">Letztes Jahr</option>
                    </select>
                    
                    <select wire:model.live="selectedCareer" 
                            class="bg-white/10 border border-white/20 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-white/40">
                        <option value="all">Alle Berufe</option>
                        <option value="betriebstechnik">Betriebstechnik</option>
                        <option value="applikationsentwicklung">Applikationsentwicklung</option>
                    </select>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-8">
        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-2 bg-blue-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold">{{ $stats['total_sessions'] }}</span>
                </div>
                <h3 class="text-gray-400 text-sm">Sessions</h3>
            </div>
            
            <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-2 bg-green-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold">{{ round($stats['average_score'], 1) }}%</span>
                </div>
                <h3 class="text-gray-400 text-sm">Durchschnitt</h3>
            </div>
            
            <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-2 bg-purple-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold">{{ round($stats['best_score'], 1) }}%</span>
                </div>
                <h3 class="text-gray-400 text-sm">Beste Punktzahl</h3>
            </div>
            
            <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-2 bg-yellow-500/20 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold">{{ $stats['total_questions'] }}</span>
                </div>
                <h3 class="text-gray-400 text-sm">Fragen beantwortet</h3>
            </div>
        </div>

        <!-- Best Scores by Career -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
                <h2 class="text-lg font-bold mb-4">Beste Prüfungsergebnisse</h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <span>Betriebstechnik</span>
                        </div>
                        <span class="text-lg font-bold {{ $bestScores['betriebstechnik'] >= 90 ? 'text-green-400' : 'text-gray-400' }}">
                            {{ round($bestScores['betriebstechnik'], 1) }}%
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <span>Applikationsentwicklung</span>
                        </div>
                        <span class="text-lg font-bold {{ $bestScores['applikationsentwicklung'] >= 90 ? 'text-green-400' : 'text-gray-400' }}">
                            {{ round($bestScores['applikationsentwicklung'], 1) }}%
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
                <h2 class="text-lg font-bold mb-4">Prüfungsstatistik</h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg">
                        <span>Bestandene Prüfungen</span>
                        <span class="text-lg font-bold text-green-400">{{ $stats['passed_exams'] }} / {{ $stats['total_exams'] }}</span>
                    </div>
                    <div class="w-full bg-gray-700 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" 
                             style="width: {{ $stats['total_exams'] > 0 ? ($stats['passed_exams'] / $stats['total_exams']) * 100 : 0 }}%">
                        </div>
                    </div>
                    <div class="text-center text-sm text-gray-400">
                        {{ $stats['total_exams'] > 0 ? round(($stats['passed_exams'] / $stats['total_exams']) * 100, 1) : 0 }}% Bestquote
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Performance -->
        <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6 mb-8">
            <h2 class="text-lg font-bold mb-4">Kategorien-Performance</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($categoryStats as $category)
                    <div class="p-4 bg-white/5 rounded-lg">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-medium">{{ $category['name'] }}</span>
                            <span class="text-sm text-gray-400">{{ $category['beruf'] }}</span>
                        </div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm text-gray-400">{{ $category['correct_answers'] }} / {{ $category['total_answers'] }}</span>
                            <span class="font-bold {{ $category['accuracy'] >= 80 ? 'text-green-400' : ($category['accuracy'] >= 60 ? 'text-yellow-400' : 'text-red-400') }}">
                                {{ round($category['accuracy'], 1) }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2">
                            <div class="h-2 rounded-full {{ $category['accuracy'] >= 80 ? 'bg-green-500' : ($category['accuracy'] >= 60 ? 'bg-yellow-500' : 'bg-red-500') }}" 
                                 style="width: {{ $category['accuracy'] }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Sessions -->
        <div class="bg-white/5 backdrop-blur-md rounded-xl border border-white/10 p-6">
            <h2 class="text-lg font-bold mb-4">Letzte Sessions</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-400 text-sm">
                            <th class="pb-3">Datum</th>
                            <th class="pb-3">Beruf</th>
                            <th class="pb-3">Typ</th>
                            <th class="pb-3">Fragen</th>
                            <th class="pb-3">Richtig</th>
                            <th class="pb-3">Punktzahl</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSessions as $session)
                            <tr class="border-t border-white/10">
                                <td class="py-3">{{ $session->created_at->format('d.m.Y H:i') }}</td>
                                <td class="py-3">{{ ucfirst($session->beruf) }}</td>
                                <td class="py-3">
                                    <span class="px-2 py-1 rounded-full text-xs {{ $session->session_type === 'pruefung' ? 'bg-red-500/20 text-red-400' : 'bg-blue-500/20 text-blue-400' }}">
                                        {{ $session->session_type === 'pruefung' ? 'Prüfung' : 'Lernen' }}
                                    </span>
                                </td>
                                <td class="py-3">{{ $session->total_questions }}</td>
                                <td class="py-3">{{ $session->score }}</td>
                                <td class="py-3">
                                    <span class="font-bold {{ $session->score_percentage >= 90 ? 'text-green-400' : ($session->score_percentage >= 70 ? 'text-yellow-400' : 'text-red-400') }}">
                                        {{ round($session->score_percentage, 1) }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if($recentSessions->isEmpty())
                    <div class="text-center py-8 text-gray-400">
                        Keine Sessions in diesem Zeitraum gefunden.
                    </div>
                @endif
            </div>
        </div>
    </main>
</div>
