<div class="min-h-screen relative">
    <!-- Main Content -->
    <div class="relative z-10 min-h-screen">
        <!-- Navigation Spacer -->
        <div class="h-16"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if (!$quizStarted)
                <div class="glass rounded-3xl shadow-2xl p-8 border border-gray-700/50">
                    <div class="text-center mb-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500/20 to-indigo-600/20 rounded-3xl mb-4 backdrop-blur-sm border border-blue-500/30 p-4">
                            <span class="text-blue-400 text-2xl font-bold">🎯</span>
                        </div>
                        <h1 class="text-3xl font-bold text-white mb-2">
                            {{ $mode === 'pruefung' ? 'Prüfungsmodus' : 'Lernmodus' }}
                        </h1>
                        <p class="text-gray-300">
                            {{ $mode === 'pruefung' ? 'Teste dein Wissen unter Zeitdruck' : 'Lerne in deinem eigenen Tempo - unendlich viele Fragen aus gewähltem Berufsfeld' }}
                        </p>
                    </div>
                    
                    @if($mode === 'pruefung')
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-300 mb-3">Berufsfeld auswählen</label>
                            <select wire:model="selectedCategory" class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700/50 rounded-xl focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 text-white">
                                <option value="">Bitte wählen...</option>
                                @foreach($categories->groupBy('beruf') as $beruf => $cats)
                                    <option value="{{ $cats->first()->id }}">{{ ucfirst($beruf) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="mb-8">
                            <label class="block text-sm font-medium text-gray-300 mb-3">Berufsfeld auswählen</label>
                            <select wire:model="selectedCategory" class="w-full px-4 py-3 bg-gray-800/50 border border-gray-700/50 rounded-xl focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 text-white">
                                <option value="">Bitte wählen...</option>
                                @foreach($categories->groupBy('beruf') as $beruf => $cats)
                                    <option value="{{ $cats->first()->id }}">{{ ucfirst($beruf) }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="bg-blue-500/10 border border-blue-500/30 rounded-xl p-6 mb-8">
                        <h3 class="font-medium text-blue-400 mb-4 flex items-center">
                            <span class="text-xl mr-2">ℹ️</span>
                            Modus-Informationen
                        </h3>
                        @if($mode === 'pruefung')
                            <ul class="text-sm text-gray-300 space-y-2">
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    15-20 zufällige Fragen aus gewähltem Berufsfeld
                                </li>
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                    Zeitdruck: 60 Sekunden pro Frage
                                </li>
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    90% zum Bestehen erforderlich
                                </li>
                            </ul>
                        @else
                            <ul class="text-sm text-gray-300 space-y-2">
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    Unbegrenzte Fragen aus gewähltem Berufsfeld
                                </li>
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    Kein Zeitdruck
                                </li>
                                <li class="flex items-center">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    Direktes Feedback zu jeder Antwort
                                </li>
                            </ul>
                        @endif
                    </div>

                    <div class="text-center">
                        <button wire:click="startQuiz" 
                                wire:loading.attr="disabled"
                                class="px-8 py-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove>
                                {{ $mode === 'pruefung' ? 'Prüfung starten' : 'Lernen beginnen' }}
                            </span>
                            <span wire:loading>
                                <i class="fas fa-spinner fa-spin mr-2"></i>
                                Wird geladen...
                            </span>
                        </button>
                    </div>
                </div>
            @else
                <!-- Quiz in progress -->
                <div class="glass rounded-3xl shadow-2xl p-8 border border-gray-700/50">
                    <!-- Progress Bar -->
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-gray-300">Frage {{ $currentQuestionIndex + 1 }} von {{ $totalQuestions }}</span>
                            @if($mode === 'pruefung')
                                <span class="text-sm text-gray-300">
                                    <i class="fas fa-clock mr-1"></i>
                                    {{ $timeLeft }}s
                                </span>
                            @endif
                        </div>
                        <div class="w-full bg-gray-800/50 rounded-full h-2">
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-2 rounded-full transition-all duration-300" 
                                 style="width: {{ ($currentQuestionIndex + 1) / $totalQuestions * 100 }}%"></div>
                        </div>
                    </div>

                    <!-- Question -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-white mb-6">{{ $currentQuestion->question }}</h2>
                        
                        @if($currentQuestion->image_path)
                            <div class="mb-6">
                                <img src="{{ asset('storage/' . $currentQuestion->image_path) }}" 
                                     alt="Question image" 
                                     class="max-w-full h-auto rounded-lg border border-gray-700/50">
                            </div>
                        @endif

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
                                        'text-left',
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
                                    <span class="{{ implode(' ', $textClasses) }}">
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

                    <!-- Action Buttons -->
                    <div class="flex justify-between">
                        <button wire:click="previousQuestion" 
                                @if($currentQuestionIndex === 0) disabled @endif
                                class="px-6 py-3 bg-gray-700/50 hover:bg-gray-700 text-gray-300 rounded-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Zurück
                        </button>
                        
                        @if($answered)
                            <button wire:click="nextQuestion" 
                                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl transition-all duration-200">
                                {{ $currentQuestionIndex === $totalQuestions - 1 ? 'Abschließen' : 'Nächste' }}
                                <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        @else
                            <button wire:click="submitAnswer" 
                                    :disabled="$selectedAnswer === null"
                                    class="px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                Antwort prüfen
                                <i class="fas fa-check ml-2"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Bottom Spacer for mobile navigation -->
        <div class="h-20 lg:hidden"></div>
    </div>
</div>
