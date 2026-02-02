<div class="bg-gray-900 text-white min-h-screen">
    <!-- Header -->
    <header class="bg-gray-800 border-b border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="mr-4 p-2 rounded-lg bg-gray-700 hover:bg-gray-600 transition-colors">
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
    <main class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-8">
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
                                class="p-4 rounded-lg border-2 {{ $selectedBeruf === 'betriebstechnik' ? 'bg-blue-600 border-blue-500' : 'bg-gray-800 border-gray-600 hover:border-gray-500' }} transition-colors">
                            <div class="flex items-center justify-center mb-2">
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="font-bold">Betriebstechnik</h3>
                        </button>
                        
                        <button wire:click="$set('selectedBeruf', 'applikationsentwicklung')"
                                class="p-4 rounded-lg border-2 {{ $selectedBeruf === 'applikationsentwicklung' ? 'bg-purple-600 border-purple-500' : 'bg-gray-800 border-gray-600 hover:border-gray-500' }} transition-colors">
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
                <div class="mb-8">
                    <label class="block text-left mb-3 text-lg font-medium">
                        Kategorien auswählen 
                        <span class="text-sm text-gray-400 font-normal">(optional)</span>
                    </label>
                    @if($selectedBeruf)
                        <div class="text-sm text-gray-400 mb-3">Verfügbare Kategorien für {{ $selectedBeruf }}:</div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-w-2xl mx-auto">
                            @foreach($categories->where('beruf', $selectedBeruf) as $category)
                                <label class="flex items-center p-3 rounded-lg border-2 {{ in_array($category->id, $selectedCategories) ? 'bg-gray-700 border-gray-500' : 'bg-gray-800 border-gray-600 hover:border-gray-500' }} transition-colors cursor-pointer">
                                    <input type="checkbox" 
                                           wire:model.live="selectedCategories" 
                                           value="{{ $category->id }}"
                                           class="mr-3 w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500">
                                    <span>{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 bg-gray-800/50 rounded-lg border border-gray-700">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <p class="text-gray-400 mb-2">Bitte wähle zuerst ein Berufsfeld aus</p>
                            <p class="text-sm text-gray-500">Danach kannst du Kategorien auswählen</p>
                        </div>
                    @endif
                </div>
                
                <!-- Start Button -->
                @if($selectedBeruf)
                <button wire:click="startQuiz" 
                        class="px-8 py-3 bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors text-lg font-medium">
                    @if($mode === 'pruefung')
                        Prüfung starten
                    @else
                        Lernen beginnen
                        @if(!empty($selectedCategories))
                            ({{ count($selectedCategories) }} Kategorien ausgewählt)
                        @else
                            (alle Kategorien)
                        @endif
                    @endif
                </button>
                @endif
            </div>
        
        @elseif($showResult)
            <!-- Results Screen -->
            <div class="max-w-2xl mx-auto bg-gray-800 rounded-xl p-8 text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center bg-blue-600">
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
                    <div class="bg-blue-600 h-2.5 rounded-full" 
                         style="width: {{ round(($correctAnswers / $totalQuestions) * 100) }}%">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-gray-700 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-green-400">{{ $correctAnswers }}</div>
                        <div class="text-sm text-gray-400">Richtig</div>
                    </div>
                    <div class="bg-gray-700 p-4 rounded-lg">
                        <div class="text-3xl font-bold text-red-400">{{ $wrongAnswers }}</div>
                        <div class="text-sm text-gray-400">Falsch</div>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('home') }}" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-lg transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Zurück zur Startseite
                    </a>
                    
                    @if($mode === 'lernen')
                    <button wire:click="restartQuiz" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors flex items-center justify-center">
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
            <div class="bg-gray-800 rounded-lg p-4 mb-4">
                <div class="text-sm text-gray-400 mb-2">Frage {{ $currentQuestionIndex + 1 }} von {{ $totalQuestions }}</div>
                <h2 class="text-lg font-semibold mb-4">{{ $currentQuestion->frage }}</h2>
                
                <div class="space-y-3">
                    @foreach($answers as $key => $answer)
                        @php
                            $isSelected = $selectedAnswer === $key;
                            $isCorrect = $answer['is_correct'];
                            $showFeedback = $showAnswer;
                        @endphp
                        
                        <button 
                            wire:click="selectAnswer('{{ $key }}')"
                            @disabled($showAnswer)
                            wire:key="answer-{{ $key }}"
                            class="w-full text-left px-4 py-3 rounded-lg transition-all duration-200 flex items-center 
                                   @if($showFeedback && $isCorrect) bg-green-900 border-2 border-green-500
                                   @elseif($showFeedback && $isSelected && !$isCorrect) bg-red-900 border-2 border-red-500
                                   @elseif(!$showFeedback && $isSelected) bg-blue-900 border-2 border-blue-500
                                   @else bg-gray-700 border border-gray-600 hover:bg-gray-600 @endif">
                            
                            <span class="w-5 h-5 rounded-full border-2 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5
                                   @if($showFeedback && $isCorrect) bg-green-500 border-green-500
                                   @elseif($showFeedback && $isSelected && !$isCorrect) bg-red-500 border-red-500
                                   @elseif(!$showFeedback && $isSelected) bg-blue-500 border-blue-500
                                   @else border-gray-500 @endif">
                                <span class="text-xs font-bold text-white">
                                    {{ strtoupper($key) }}
                                </span>
                            </span>
                            
                            <span class="text-left flex-1
                                   @if($showFeedback && $isCorrect) text-green-400
                                   @elseif($showFeedback && $isSelected && !$isCorrect) text-red-400
                                   @elseif(!$showFeedback && $isSelected) text-blue-400
                                   @else text-gray-200 @endif">
                                {{ $answer['text'] }}
                                
                                @if($showFeedback)
                                    @if($isCorrect)
                                        <div class="mt-1 text-xs text-green-400 font-medium flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Richtige Antwort
                                        </div>
                                    @elseif($isSelected)
                                        <div class="mt-1 text-xs text-red-400 font-medium flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Deine Auswahl
                                        </div>
                                    @endif
                                @endif
                            </span>
                        </button>
                    @endforeach
                    
                    @if($showAnswer && !$isCorrect)
                        @php
                            $correctAnswer = null;
                            foreach($answers as $key => $answer) {
                                if ($answer['is_correct']) {
                                    $correctAnswer = [
                                        'key' => $key,
                                        'text' => $answer['text']
                                    ];
                                    break;
                                }
                            }
                        @endphp
                        @if($correctAnswer)
                            <div class="mt-3 p-2 bg-blue-900/50 border border-blue-500/50 rounded">
                                <p class="text-blue-300 text-xs">
                                    Richtige Antwort: <span class="font-bold">{{ strtoupper($correctAnswer['key']) }}. {{ $correctAnswer['text'] }}</span>
                                </p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="flex justify-between items-center mt-3">
                <div class="text-xs text-gray-400">
                    @if($showAnswer)
                        @if($isCorrect)
                            <span class="text-green-400">
                                <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Richtig!
                            </span>
                        @else
                            <span class="text-red-400">
                                <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Leider falsch
                            </span>
                        @endif
                    @endif
                </div>
                
                <div class="flex gap-3">
                    <!-- Lernen beenden Button -->
                    <a href="{{ route('home') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg transition-colors flex items-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Lernen beenden
                    </a>
                    
                    @if(!$showAnswer)
                        <button wire:click="submitAnswer" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors flex items-center text-sm">
                            Antwort prüfen
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @else
                        <button wire:click="nextQuestion" 
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors flex items-center text-sm">
                            {{ $currentQuestionIndex < $totalQuestions - 1 ? 'Nächste Frage' : 'Ergebnisse anzeigen' }}
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </main>
</div>
