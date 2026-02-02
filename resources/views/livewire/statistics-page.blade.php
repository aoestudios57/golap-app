<div class="min-h-screen relative">
    <!-- Main Content -->
    <div class="relative z-10 min-h-screen">
        <!-- Navigation Spacer -->
        <div class="h-16"></div>
        
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Welcome Section -->
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-3xl mb-4 backdrop-blur-sm border border-blue-500/30 p-4">
                    <span class="text-blue-400 text-2xl font-bold">📊</span>
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">Statistiken</h1>
                <p class="text-lg text-gray-300">Deine Lernfortschritte und Ergebnisse</p>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="glass rounded-3xl shadow-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Gesamtfragen</p>
                            <p class="text-2xl font-bold text-white">{{ $totalQuestions }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-blue-500/30">
                            <span class="text-blue-400 text-xl">📚</span>
                        </div>
                    </div>
                </div>
                
                <div class="glass rounded-3xl shadow-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Richtig beantwortet</p>
                            <p class="text-2xl font-bold text-green-400">{{ $correctAnswers }}</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500/20 to-emerald-600/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-green-500/30">
                            <span class="text-green-400 text-xl">✅</span>
                        </div>
                    </div>
                </div>
                
                <div class="glass rounded-3xl shadow-2xl p-6 border border-gray-700/50 transform transition-all duration-300 hover:scale-105">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-400">Erfolgsquote</p>
                            <p class="text-2xl font-bold text-blue-400">{{ $successRate }}%</p>
                        </div>
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-500/20 to-orange-600/20 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-yellow-500/30">
                            <span class="text-yellow-400 text-xl">🏆</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Progress by Career Field -->
            <div class="glass rounded-3xl shadow-2xl p-8 border border-gray-700/50 mb-10">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
                    <span class="text-2xl mr-3">📈</span>
                    Fortschritt nach Berufsfeld
                </h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    @foreach($statisticsByCareer as $career => $stats)
                        <div class="border-l-4 border-blue-500 pl-6 py-4">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-xl font-bold text-white">{{ ucfirst($career) }}</h3>
                                    <p class="text-sm text-gray-400">
                                        {{ number_format($stats['success_rate'], 1) }}% Erfolgsquote
                                    </p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-blue-400">
                                        {{ $stats['correct'] }}/{{ $stats['total'] }}
                                    </div>
                                    <div class="text-sm text-gray-400">Fragen</div>
                                </div>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="mb-4">
                                <div class="w-full bg-gray-800/50 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-3 rounded-full transition-all duration-500" 
                                         style="width: {{ $stats['success_rate'] }}%"></div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="text-lg font-bold text-white">{{ $stats['total'] }}</div>
                                    <div class="text-xs text-gray-400">Gesamt</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-green-400">{{ $stats['correct'] }}</div>
                                    <div class="text-xs text-gray-400">Richtig</div>
                                </div>
                                <div>
                                    <div class="text-lg font-bold text-blue-400">{{ number_format($stats['success_rate'], 1) }}%</div>
                                    <div class="text-xs text-gray-400">Quote</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Quiz Sessions -->
            <div class="glass rounded-3xl shadow-2xl p-8 border border-gray-700/50">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
                    <span class="text-2xl mr-3">🕐</span>
                    Letzte Quiz-Sitzungen
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-700/50">
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Datum</th>
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Modus</th>
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Berufsfeld</th>
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Fragen</th>
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Richtig</th>
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Quote</th>
                                <th class="text-left py-3 px-4 text-gray-400 font-medium">Ergebnis</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSessions as $session)
                                <tr class="border-b border-gray-700/30 hover:bg-gray-800/30 transition-colors">
                                    <td class="py-3 px-4 text-gray-300">{{ $session->created_at->format('d.m.Y H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium 
                                            {{ $session->session_type === 'pruefung' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : 'bg-blue-500/20 text-blue-400 border border-blue-500/30' }}">
                                            {{ ucfirst($session->session_type) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-gray-300">{{ ucfirst($session->beruf) }}</td>
                                    <td class="py-3 px-4 text-gray-300">{{ $session->total_questions }}</td>
                                    <td class="py-3 px-4 text-gray-300">{{ $session->correct_answers }}</td>
                                    <td class="py-3 px-4">
                                        <span class="font-medium {{ $session->score >= 90 ? 'text-green-400' : ($session->score >= 70 ? 'text-yellow-400' : 'text-red-400') }}">
                                            {{ number_format($session->score, 1) }}%
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($session->session_type === 'pruefung')
                                            @if($session->score >= 90)
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-400 border border-green-500/30">
                                                    ✅ Bestanden
                                                </span>
                                            @else
                                                <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400 border border-red-500/30">
                                                    ❌ Nicht bestanden
                                                </span>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-blue-500/20 text-blue-400 border border-blue-500/30">
                                                📚 Training
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Bottom Spacer for mobile navigation -->
        <div class="h-20 lg:hidden"></div>
    </div>
</div>
