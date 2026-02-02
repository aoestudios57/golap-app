<div class="bg-gray-900 text-white min-h-screen pb-24">
    <style>
        input[type="checkbox"] {
            -webkit-appearance: auto !important;
            -moz-appearance: auto !important;
            appearance: auto !important;
        }
    </style>
    <!-- Header -->
    <header class="bg-gray-800 border-b border-gray-700">
        <div class="px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="mr-3 p-2 rounded-lg bg-gray-700 hover:bg-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <h1 class="text-lg font-bold">
                        @if(!$quizStarted)
                            @if($mode === 'pruefung')
                                Prüfung starten
                            @else
                                Lernen beginnen
                            @endif
                        @else
                            {{ ucfirst($selectedBeruf) }} {{ $mode === 'pruefung' ? 'Prüfung' : 'Lernen' }}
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
    <main class="px-4 py-4">
        @if(!$quizStarted)
            <!-- Setup Screen -->
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold mb-4">
                    @if($mode === 'pruefung')
                        Prüfung starten
                    @else
                        Lernen beginnen
                    @endif
                </h2>
                <p class="text-gray-400 mb-6 text-sm">
                    @if($mode === 'pruefung')
                        Wähle dein Berufsfeld für die Prüfung
                    @else
                        Wähle dein Berufsfeld und Kategorien zum Lernen
                    @endif
                </p>
                
                <!-- Career Selection -->
                <div class="mb-6">
                    <label class="block text-left text-sm font-medium mb-2">Berufsfeld</label>
                    <div class="space-y-2">
                        @foreach($categories->pluck('beruf')->unique() as $beruf)
                            <label class="flex items-center p-3 bg-gray-800 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors">
                                <input type="radio" name="beruf" value="{{ $beruf }}" 
                                       wire:model="selectedBeruf"
                                       class="mr-3 text-blue-600">
                                <span class="capitalize">{{ $beruf }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                
                @if($mode === 'lernen')
                <!-- Category Selection -->
                <div class="mb-6">
                    <label class="block text-left text-sm font-medium mb-2">Kategorien (optional)</label>
                    <div class="text-xs text-gray-400 mb-2">
                        @if($selectedBeruf)
                            Wähle Kategorien für {{ $selectedBeruf }}
                        @else
                            Bitte wähle zuerst ein Berufsfeld aus
                        @endif
                    </div>
                    <div class="space-y-2 max-h-40 overflow-y-auto">
                        @if($selectedBeruf)
                            <div class="text-xs text-blue-400 mb-2">
                                Debug: Found {{ $categories->where('beruf', $selectedBeruf)->count() }} categories for {{ $selectedBeruf }}
                            </div>
                            @foreach($categories->where('beruf', $selectedBeruf) as $category)
                                <label class="flex items-center p-3 bg-gray-800 rounded-lg cursor-pointer hover:bg-gray-700 transition-colors border border-gray-600">
                                    <input type="checkbox" value="{{ $category->id }}" 
                                           wire:model="selectedCategories"
                                           class="w-6 h-6 mr-3 accent-blue-600">
                                    <span class="flex-1">{{ $category->name }} (ID: {{ $category->id }})</span>
                                </label>
                            @endforeach
                        @else
                            <div class="text-center text-gray-500 py-8">
                                <svg class="w-12 h-12 mx-auto mb-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <p>Keine Kategorien verfügbar</p>
                                <p class="text-xs">Wähle ein Berufsfeld aus um Kategorien zu sehen</p>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
                
                <button wire:click="startQuiz" 
                        :disabled="!$selectedBeruf"
                        class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 disabled:bg-gray-600 disabled:cursor-not-allowed text-white font-semibold rounded-lg transition-colors">
                    {{ $mode === 'pruefung' ? 'Prüfung starten' : 'Lernen beginnen' }}
                </button>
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
                        Beenden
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
