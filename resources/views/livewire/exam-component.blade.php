<div class="min-h-screen bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 text-white">
    <!-- Fixed Header -->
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
                        @if(!$examStarted)
                            Prüfungsmodus
                        @else
                            {{ ucfirst($career) }} Prüfung
                        @endif
                    </h1>
                </div>
                
                @if($examStarted && !$examCompleted)
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 bg-white/10 px-3 py-1 rounded-full {{ $timeLeft <= 10 ? 'animate-pulse bg-red-500/20' : '' }}">
                        <svg class="w-5 h-5 {{ $timeLeft <= 10 ? 'text-red-400' : 'text-yellow-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-mono font-bold {{ $timeLeft <= 10 ? 'text-red-400' : 'text-white' }}">{{ str_pad(floor($timeLeft / 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad($timeLeft % 60, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="text-sm text-gray-300">
                        Frage {{ $currentQuestionIndex + 1 }} von {{ count($questions) }}
                    </div>
                </div>
                @endif
            </div>
            
            @if($examStarted && !$examCompleted)
            <div class="h-1 bg-gray-700">
                <div class="h-full bg-gradient-to-r from-blue-500 to-purple-600 transition-all duration-300" 
                     style="width: {{ $progress }}%">
                </div>
            </div>
            @endif
        </div>
    </header>

    <!-- Main Content with padding for fixed header -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-8">
        @if(!$examStarted)
            <!-- Career Selection -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Wähle dein Berufsfeld</h2>
                <p class="text-gray-400 mb-8">Wähle das Berufsfeld, in dem du die Prüfung ablegen möchtest.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto">
                    <!-- Betriebstechnik Card -->
                    <div class="bg-white/10 backdrop-blur-md rounded-xl border border-white/20 p-6 hover:bg-white/15 transition-colors cursor-pointer"
                         wire:click="startExam('betriebstechnik')">
                        <div class="flex items-center justify-center mb-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Betriebstechnik</h3>
                        <p class="text-gray-400 text-sm">15-20 Fragen mit Zeitlimit</p>
                    </div>
                    
                    <!-- Applikationsentwicklung Card -->
                    <div class="bg-white/10 backdrop-blur-md rounded-xl border border-white/20 p-6 hover:bg-white/15 transition-colors cursor-pointer"
                         wire:click="startExam('applikationsentwicklung')">
                        <div class="flex items-center justify-center mb-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Applikationsentwicklung</h3>
                        <p class="text-gray-400 text-sm">15-20 Fragen mit Zeitlimit</p>
                    </div>
                </div>
                
                <div class="mt-12 p-4 bg-yellow-500/10 border border-yellow-500/30 rounded-lg max-w-2xl mx-auto">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-400 mt-0.5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        <div>
                            <h4 class="font-bold text-yellow-400">Wichtiger Hinweis</h4>
                            <p class="text-sm text-yellow-300">Die Prüfung besteht aus 15-20 zufälligen Fragen mit einem Zeitlimit von 60 Sekunden pro Frage. Du benötigst mindestens 90% richtige Antworten, um die Prüfung zu bestehen.</p>
                        </div>
                    </div>
                </div>
            </div>
        
        @elseif($examCompleted)
            <!-- Exam Results -->
            <div class="max-w-2xl mx-auto bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 p-8 text-center">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center {{ $examResults['passed'] ? 'bg-green-500/20' : 'bg-red-500/20' }}">
                    @if($examResults['passed'])
                        <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    @else
                        <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    @endif
                </div>
                
                <h2 class="text-3xl font-bold mb-2">
                    {{ $examResults['passed'] ? 'Bestanden!' : 'Nicht bestanden' }}
                </h2>
                
                <div class="text-5xl font-bold mb-6 {{ $examResults['passed'] ? 'text-green-400' : 'text-red-400' }}">
                    {{ $examResults['percentage'] }}%
                </div>
                
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="bg-white/5 p-4 rounded-lg">
                        <div class="text-2xl font-bold">{{ $examResults['correct'] }}</div>
                        <div class="text-sm text-gray-400">Richtig</div>
                    </div>
                    <div class="bg-white/5 p-4 rounded-lg">
                        <div class="text-2xl font-bold">{{ $examResults['wrong'] }}</div>
                        <div class="text-sm text-gray-400">Falsch</div>
                    </div>
                    <div class="bg-white/5 p-4 rounded-lg">
                        <div class="text-2xl font-bold">{{ $examResults['total'] }}</div>
                        <div class="text-sm text-gray-400">Gesamt</div>
                    </div>
                </div>
                
                @if($examResults['passed'])
                    <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg mb-6">
                        Herzlichen Glückwunsch! Du hast die Prüfung bestanden.
                    </div>
                @else
                    <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg mb-6">
                        Leider nicht bestanden. Du benötigst mindestens 90% richtige Antworten.
                    </div>
                @endif
                
                <div class="flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-3 justify-center">
                    <a href="{{ route('home') }}" class="px-6 py-3 bg-white/10 hover:bg-white/20 rounded-lg transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Zurück zur Startseite
                    </a>
                    
                    <button wire:click="$refresh" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-lg transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Erneut versuchen
                    </button>
                </div>
            </div>
            
        @else
            <!-- Question -->
            <div class="bg-white/5 backdrop-blur-md rounded-2xl border border-white/10 p-6 mb-6"
                 wire:key="question-{{ $currentQuestionIndex }}">
                <div class="text-sm text-gray-400 mb-2">Frage {{ $currentQuestionIndex + 1 }} von {{ count($questions) }}</div>
                <h2 class="text-xl font-bold mb-6">{{ $currentQuestion['question'] }}</h2>
                
                <div class="space-y-3">
                    @foreach($currentQuestion['answers'] as $answer)
                        @php
                            $isSelected = $selectedAnswer == $answer['id'];
                            $isCorrect = $answer['is_correct'];
                            $showFeedback = $showResult;
                            
                            $buttonClasses = [
                                'w-full text-left p-4 rounded-lg transition-all duration-200',
                                'flex items-start',
                                $showFeedback && $isCorrect ? 'bg-green-500/10 border-2 border-green-500' : '',
                                $showFeedback && $isSelected && !$isCorrect ? 'bg-red-500/10 border-2 border-red-500' : '',
                                !$showFeedback && $isSelected ? 'bg-blue-500/10 border-2 border-blue-500' : 'border border-white/10',
                                !$showFeedback ? 'hover:border-white/30' : ''
                            ];
                            
                            $circleClasses = [
                                'w-6 h-6 rounded-full border-2 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5',
                                $showFeedback && $isCorrect ? 'bg-green-500 border-green-500' : '',
                                $showFeedback && $isSelected && !$isCorrect ? 'bg-red-500 border-red-500' : '',
                                !$showFeedback && $isSelected ? 'bg-blue-500 border-blue-500' : 'border-gray-500',
                            ];
                            
                            $textClasses = [
                                'text-left',
                                $showFeedback && $isCorrect ? 'text-green-400' : '',
                                $showFeedback && $isSelected && !$isCorrect ? 'text-red-400' : '',
                                !$showFeedback && $isSelected ? 'text-blue-400' : 'text-gray-200',
                            ];
                        @endphp
                        
                        <button 
                            wire:click="selectAnswer('{{ $answer['id'] }}')"
                            @disabled($showResult)
                            class="{{ implode(' ', $buttonClasses) }}"
                            wire:key="answer-{{ $answer['id'] }}-{{ $currentQuestionIndex }}">
                            
                            <span class="{{ implode(' ', $circleClasses) }}">
                                <span class="text-xs font-bold text-white">
                                    {{ strtoupper($answer['id']) }}
                                </span>
                            </span>
                            
                            <span class="{{ implode(' ', $textClasses) }}">
                                {{ $answer['answer'] }}
                                
                                @if($showFeedback)
                                    @if($isCorrect)
                                        <div class="mt-1 text-sm text-green-400 font-medium flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Richtige Antwort
                                        </div>
                                    @elseif($isSelected)
                                        <div class="mt-1 text-sm text-red-400 font-medium flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Deine Auswahl
                                        </div>
                                    @endif
                                @endif
                            </span>
                        </button>
                    @endforeach
                    
                    @if($showResult && !$isCorrect)
                        @php
                            $correctAnswer = collect($currentQuestion['answers'])->firstWhere('is_correct');
                        @endphp
                        @if($correctAnswer)
                            <div class="mt-4 p-3 bg-blue-500/10 border border-blue-500/30 rounded-lg">
                                <p class="text-blue-300 text-sm">
                                    <span class="font-medium">Hinweis:</span> Die richtige Antwort ist 
                                    <span class="font-bold">{{ strtoupper($correctAnswer['id']) }}. {{ $correctAnswer['answer'] }}</span>
                                </p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-400">
                    @if($showResult)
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
                
                @if($showResult)
                    <button 
                        wire:click="nextQuestion"
                        class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 rounded-lg transition-colors flex items-center">
                        {{ $currentQuestionIndex < count($questions) - 1 ? 'Nächste Frage' : 'Ergebnisse anzeigen' }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                @endif
            </div>
        @endif
    </main>
</div>

@push('scripts')
<script>
    // Simple timer implementation
    let timerInterval;
    
    function startTimer() {
        clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            @this.dispatch('timerTick');
        }, 1000);
    }
    
    function stopTimer() {
        clearInterval(timerInterval);
    }
    
    // Start timer when page loads if exam is active
    document.addEventListener('DOMContentLoaded', function() {
        @if($examStarted && !$examCompleted && !$showResult)
            startTimer();
        @endif
    });
    
    // Listen for Livewire updates to restart timer if needed
    document.addEventListener('livewire:update', function() {
        @if($examStarted && !$examCompleted && !$showResult)
            setTimeout(startTimer, 100);
        @endif
    });
    
    // Clean up
    window.addEventListener('beforeunload', stopTimer);
</script>
@endpush
