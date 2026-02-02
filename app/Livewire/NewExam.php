<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\Category;
use App\Models\QuestionAnswer;
use App\Models\QuizSession;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class NewExam extends Component
{
    public $career;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $selectedAnswer = null;
    public $showResult = false;
    public $isCorrect = false;
    public $score = 0;
    public $totalQuestions = 0;
    public $timeLeft = 60;
    public $examCompleted = false;
    public $examStarted = false;
    public $examResults = [];
    public $progress = 0;
    public $correctAnswers = 0;
    public $wrongAnswers = 0;

    protected $listeners = ['timerTick' => 'decrementTimer'];

    public function mount($career = null)
    {
        $this->career = $career;
    }

    public function startExam($career)
    {
        $this->career = $career;
        $this->loadQuestions();
        $this->examStarted = true;
        $this->startTimer();
    }

    private function loadQuestions()
    {
        // Get 15-20 random questions from the selected career
        $this->totalQuestions = rand(15, 20);
        
        // Eager load the category relationship
        $questions = Question::with('category')
            ->whereHas('category', function($query) {
                $query->where('beruf', $this->career);
            })
            ->inRandomOrder()
            ->take($this->totalQuestions)
            ->get();

        if ($questions->isEmpty()) {
            session()->flash('error', 'Keine Fragen für das ausgewählte Berufsfeld gefunden.');
            return redirect()->route('home');
        }

        $this->questions = $questions->map(function($question) {
            $answers = [];
            
            // Add all possible answers with proper text
            $answerOptions = [
                'A' => trim($question->antwort_a ?? ''),
                'B' => trim($question->antwort_b ?? ''),
                'C' => trim($question->antwort_c ?? ''),
                'D' => trim($question->antwort_d ?? '')
            ];

            foreach ($answerOptions as $key => $answer) {
                // Clean up the answer text - remove line breaks and extra spaces
                $cleanAnswer = preg_replace('/\s+/', ' ', $answer);
                
                // Only add if answer is not empty and not null
                if (!empty($cleanAnswer)) {
                    $answers[] = [
                        'id' => $key,
                        'text' => $cleanAnswer,
                        'is_correct' => $question->richtige_antwort === $key
                    ];
                }
            }

            // Shuffle answers
            shuffle($answers);

            return [
                'id' => $question->id,
                'text' => preg_replace('/\s+/', ' ', $question->frage), // Clean up question text
                'answers' => $answers,
                'difficulty' => $question->schwierigkeit,
                'category_id' => $question->category_id,
                'richtige_antwort' => $question->richtige_antwort
            ];
        })->toArray();

        // Set initial progress
        $this->updateProgress();
    }

    public function selectAnswer($answerId)
    {
        if ($this->showResult || !$answerId) return;

        $this->selectedAnswer = $answerId;
        $this->showResult = true;

        // Check if answer is correct
        $currentQuestion = $this->questions[$this->currentQuestionIndex];
        $selectedAnswer = collect($currentQuestion['answers'])
            ->firstWhere('id', $answerId);
        
        $this->isCorrect = $selectedAnswer['is_correct'] ?? false;

        // Update score
        if ($this->isCorrect) {
            $this->score++;
            $this->correctAnswers++;
        } else {
            $this->wrongAnswers++;
        }

        // Save answer
        QuestionAnswer::create([
            'user_id' => Auth::id(),
            'question_id' => $currentQuestion['id'],
            'answer_id' => $answerId,
            'is_correct' => $this->isCorrect,
        ]);

        // Update progress
        $this->updateProgress();
    }

    public function nextQuestion()
    {
        $this->currentQuestionIndex++;
        $this->selectedAnswer = null;
        $this->showResult = false;
        $this->isCorrect = false;

        if ($this->currentQuestionIndex >= count($this->questions)) {
            $this->finishExam();
        } else {
            $this->resetTimer();
        }

        $this->updateProgress();
    }

    public function finishExam()
    {
        $this->examCompleted = true;
        $this->examResults = [
            'total' => count($this->questions),
            'correct' => $this->correctAnswers,
            'wrong' => $this->wrongAnswers,
            'score_percentage' => round(($this->correctAnswers / count($this->questions)) * 100, 2)
        ];

        // Save exam results
        QuizSession::create([
            'user_id' => Auth::id(),
            'beruf' => $this->career,
            'score' => $this->correctAnswers,
            'total_questions' => $this->totalQuestions,
            'score_percentage' => $this->examResults['score_percentage'],
            'session_type' => 'pruefung'
        ]);
    }

    public function startTimer()
    {
        $this->dispatch('start-timer');
    }

    public function resetTimer()
    {
        $this->timeLeft = 60;
    }

    public function decrementTimer()
    {
        if ($this->timeLeft > 0) {
            $this->timeLeft--;
        } else {
            // Time's up, move to next question
            if (!$this->showResult && $this->examStarted && !$this->examCompleted) {
                $this->nextQuestion();
            }
        }
    }

    private function updateProgress()
    {
        $this->progress = $this->totalQuestions > 0 
            ? (($this->currentQuestionIndex) / $this->totalQuestions) * 100 
            : 0;
    }

    public function render()
    {
        return view('livewire.new-exam', [
            'currentQuestion' => $this->questions[$this->currentQuestionIndex] ?? null
        ]);
    }
}
