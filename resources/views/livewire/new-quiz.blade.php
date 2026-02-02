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
                    <h1 class="text-xl font-bold">
                        @if($mode === 'pruefung')
                            Prüfungsmodus
                        @else
                            Lernmodus
                        @endif
                    </h1>
                </div>
                
                @if($quizStarted && !$showResult)
                <div class="text-sm text-gray-300">
                    Frage {{ $currentQuestionIndex + 1 }} von {{ $totalQuestions }}
                </div>
                @endif
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-8">
        @if(!$quizStarted)
            <!-- Setup Screen -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">
                    @if($mode === 'pruefung')
                        Prüfung starten
                    @else
                        Lernen beginnen
                    @endif
                </h2>
                <p class="text-gray-400 mb-8">
                    @if($mode === 'pruefung')
                        Wähle dein Berufsfeld und Kategorie für die Prüfung.
                    @else
                        Wähle dein Berufsfeld und Kategorien zum Lernen.
                    @endif
                </p>
                
                <!-- Career Selection -->
                <div class="mb-8">
                    <label class="block text-left mb-3 text-lg font-medium">Berufsfeld auswählen</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-2xl mx-auto">
                        <button wire:click="$set('selectedBeruf', 'betriebstechnik')"
                                class="p-4 rounded-lg border-2 {{ $selectedBeruf === 'betriebstechnik' ? 'bg-blue-500/20 border-blue-500' : 'bg-white/5 border-white/10 hover:border-white/30' }} transition-colors">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="font-bold">Betriebstechnik</h3>
                        </button>
                        
                        <button wire:click="$set('selectedBeruf', 'applikationsentwicklung')"
                                class="p-4 rounded-lg border-2 {{ $selectedBeruf === 'applikationsentwicklung' ? 'bg-purple-500/20 border-purple-500' : 'bg-white/5 border-white/10 hover:border-white/30' }} transition-colors">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="font-bold">Applikationsentwicklung</h3>
                        </button>
                    </div>
                </div>
                
                <!-- Category Selection -->
                @if($selectedBeruf)
                <div class="mb-8">
                    <label class="block text-left mb-3 text-lg font-medium">Kategorien auswählen</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-w-2xl mx-auto">
                        @foreach($categories->where('beruf', $selectedBeruf) as $category)
                            <label class="flex items-center p-3 rounded-lg border-2 {{ in_array($category->id, $selectedCategories) ? 'bg-white/10 border-white/30' : 'bg-white/5 border-white/10 hover:border-white/20' }} transition-colors cursor-pointer">
                                <input type="checkbox" 
                                       wire:model.live="selectedCategories" 
                                       value="{{ $category->id }}"
                                       class="mr-3 w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                    <span>{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Start Button -->
                @if($selectedBeruf && !empty($selectedCategories))
                <button wire:click="startQuiz" 
                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-lg transition-colors text-lg font-medium">
                    @if($mode === 'pruefung')
                        Prüfung starten
                    @else
                        Lernen beginnen
                    @endif
                </button>
                @endif
            </div>
        
        @elseif($showResult)
            <!-- Results Screen -->
            <div class="max-w-2xl mx-auto bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 p-8 text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center bg-gradient-to-r from-blue-500 to-purple-600">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                
                <h2 class="text-2xl font-bold mb-2">
                    @if($mode === 'pruefung')
                        Prüfung abgeschlossen
                    @else
                        Lernsession beendet
                    @endif
                </h2>
                
                <div class="text-gray-400 mb-8">
                    Du hast {{ $correctAnswers }} von {{ $totalQuestions }} Fragen richtig beantwortet.
                </div>
                
                <div class="w-full bg-gray-700 rounded-full h-2.5 mb-8">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2.5 rounded-full" 
                         style="width: {{ round(($correctAnswers / $totalQuestions) * 100) }}%">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-white/5 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-green-400">{{ $correctAnswers }}</div>
                        <div class="text-sm text-gray-400">Richtig</div>
                    </div>
                    <div class="bg-white/5 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-red-400">{{ $wrongAnswers }}</div>
                        <div class="text-sm text-gray-400">Falsch</div>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('home') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 rounded-lg transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Zurück zur Startseite
                    </a>
                    
                    @if($mode === 'lernen')
                    <button wire:click="restartQuiz" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-lg transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Weitere Fragen
                    </button>
                    @endif
                </div>
            </div>
            
        @else
            <!-- Question -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 p-6 mb-6">
                <div class="text-sm text-gray-400 mb-2">Frage {{ $currentQuestionIndex + 1 }} von {{ $totalQuestions }}</div>
                <h2 class="text-xl font-bold mb-6">{{ $currentQuestion->frage }}</h2>
                
                <div class="space-y-3">
                    @foreach($currentAnswers as $key => $answer)
                        @php
                            $isCorrect = $showAnswer && strtoupper($key) === strtoupper($currentQuestion->richtige_antwort);
                            $isIncorrect = $showAnswer && $selectedAnswer === $key && !$isCorrect;
                            $isSelected = $selectedAnswer === $key;
                            
                            $buttonClasses = [
                                'w-full text-left px-6 py-4 rounded-xl transition-all duration-200',
                                'flex items-center',
                                $isCorrect ? 'bg-green-500/10 border-2 border-green-500' : '',
                                $isIncorrect ? 'bg-red-500/10 border-2 border-red-500' : '',
                                !$showAnswer && $isSelected ? 'bg-blue-500/10 border-2 border-blue-500' : '',
                                !$showAnswer ? 'hover:bg-gray-700/50 border border-gray-700/50' : '',
                                $showAnswer && !$isSelected && !$isCorrect ? 'opacity-70' : ''
                            ];
                            
                            $circleClasses = [
                                'w-8 h-8 rounded-full border-2 flex items-center justify-center mr-4 flex-shrink-0',
                                $isCorrect ? 'border-green-500 bg-green-500' : '',
                                $isIncorrect ? 'border-red-500 bg-red-500' : '',
                                !$showAnswer && $isSelected ? 'border-blue-500 bg-blue-500' : 'border-gray-600',
                            ];
                            
                            $textClasses = [
                                'text-left flex-1',
                                $isCorrect ? 'text-green-400' : '',
                                $isIncorrect ? 'text-red-400' : '',
                                !$showAnswer && $isSelected ? 'text-blue-400' : 'text-gray-300',
                            ];
                        @endphp
                        
                        <button wire:click="selectAnswer('{{ $key }}')" 
                                class="{{ implode(' ', $buttonClasses) }}"
                                {{ $showAnswer ? 'disabled' : '' }}
                                wire:key="answer-{{ $key }}">
                            <span class="{{ implode(' ', $circleClasses) }}">
                                <span class="text-sm font-bold {{ $isSelected || $isCorrect || $isIncorrect ? 'text-white' : 'text-gray-400' }}">
                                    {{ strtoupper($key) }}
                                </span>
                            </span>
                            <span class="{{ implode(' ', $textClasses) }}" style="color: #ffffff !important;">
                                {{ $answer }}
                                @if($isCorrect && $showAnswer)
                                    <span class="ml-2 text-green-400 text-sm font-medium">(Richtige Antwort)</span>
                                @elseif($isIncorrect && $showAnswer)
                                    <span class="ml-2 text-red-400 text-sm font-medium">(Deine Auswahl)</span>
                                @endif
                            </span>
                        </button>
                    @endforeach
                    
                    @if($showAnswer && $selectedAnswer && strtoupper($selectedAnswer) !== strtoupper($currentQuestion->richtige_antwort))
                        <div class="mt-4 p-4 bg-red-500/10 border border-red-500/30 rounded-xl">
                            <p class="text-red-400 font-medium">
                                <i class="fas fa-info-circle mr-2"></i>
                                Die richtige Antwort ist: <span class="font-bold">{{ strtoupper($currentQuestion->richtige_antwort) }}</span>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-400">
                    @if($showAnswer)
                        @if($isCorrect)
                            <span class="text-green-400">
                                <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Richtig!
                            </span>
                        @else
                            <span class="text-red-400">
                                <svg class="w-5 h-5 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Leider falsch
                            </span>
                        @endif
                    @endif
                </div>
                
                <div class="flex gap-3">
                    @if(!$showAnswer)
                        <button wire:click="submitAnswer" 
                                wire:target="submitAnswer"
                                class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-lg transition-colors flex items-center">
                            Antwort prüfen
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @else
                        <button wire:click="nextQuestion" 
                                class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-lg transition-colors flex items-center">
                            {{ $currentQuestionIndex < $totalQuestions - 1 ? 'Nächste Frage' : 'Ergebnisse anzeigen' }}
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </main>
</div>
