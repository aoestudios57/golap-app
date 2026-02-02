<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\Category;
use App\Models\QuizSession;
use App\Models\QuestionAnswer;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExamComponent extends Component
{
    public $career;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $selectedAnswer = null;
    public $showResult = false;
    public $isCorrect = false;
    public $score = 0;
    public $timeLeft = 60;
    public $examCompleted = false;
    public $examStarted = false;
    public $examResults = [];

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
        $questionCount = rand(15, 20);
        
        // Eager load the category relationship
        $questions = Question::with('category')
            ->whereHas('category', function($query) {
                $query->where('beruf', $this->career);
            })
            ->inRandomOrder()
            ->take($questionCount)
            ->get();

        if ($questions->isEmpty()) {
            session()->flash('error', 'Keine Fragen für das ausgewählte Berufsfeld gefunden.');
            return redirect()->route('home');
        }

        $this->questions = $questions->map(function($question) {
            // Create answers array with all possible answers
            $answers = [];
            
            // Add answer A
            if (!empty($question->antwort_a)) {
                $answers[] = [
                    'id' => 'A',
                    'answer' => $question->antwort_a,
                    'is_correct' => $question->richtige_antwort === 'A'
                ];
            }
            
            // Add answer B
            if (!empty($question->antwort_b)) {
                $answers[] = [
                    'id' => 'B',
                    'answer' => $question->antwort_b,
                    'is_correct' => $question->richtige_antwort === 'B'
                ];
            }
            
            // Add answer C if it exists
            if (!empty($question->antwort_c)) {
                $answers[] = [
                    'id' => 'C',
                    'answer' => $question->antwort_c,
                    'is_correct' => $question->richtige_antwort === 'C'
                ];
            }
            
            // Add answer D if it exists
            if (!empty($question->antwort_d)) {
                $answers[] = [
                    'id' => 'D',
                    'answer' => $question->antwort_d,
                    'is_correct' => $question->richtige_antwort === 'D'
                ];
            }

            // Shuffle answers to randomize their order
            shuffle($answers);

            return [
                'id' => $question->id,
                'question' => $question->frage,
                'category_id' => $question->category_id,
                'answers' => $answers,
                'schwierigkeit' => $question->schwierigkeit,
                'created_at' => $question->created_at,
                'updated_at' => $question->updated_at
            ];
        })->toArray();

        // Set the current question
        $this->currentQuestion = $this->questions[0] ?? null;
        $this->currentQuestionIndex = 0;
    }

    public function selectAnswer($answerId)
    {
        if ($this->showResult || !$answerId) return;

        $this->selectedAnswer = $answerId;
        $currentQuestion = $this->questions[$this->currentQuestionIndex];
        
        // Find the selected answer
        $selectedAnswer = collect($currentQuestion['answers'])
            ->firstWhere('id', $answerId);
        
        $this->isCorrect = $selectedAnswer['is_correct'] ?? false;

        if ($this->isCorrect) {
            $this->score++;
        }

        $this->showResult = true;
        $this->stopTimer();
        
        // Save the answer
        if (auth()->check()) {
            QuestionAnswer::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'question_id' => $currentQuestion['id'],
                ],
                [
                    'selected_answer' => $answerId,
                    'is_correct' => $this->isCorrect,
                    'answered_at' => now(),
                ]
            );
        }
    }

    public function nextQuestion()
    {
        $this->showResult = false;
        $this->selectedAnswer = null;
        $this->timeLeft = 60;
        
        if ($this->currentQuestionIndex < count($this->questions) - 1) {
            $this->currentQuestionIndex++;
            $this->startTimer();
        } else {
            $this->finishExam();
        }
    }

    public function startTimer()
    {
        $this->dispatch('start-timer');
    }

    public function stopTimer()
    {
        $this->dispatch('stop-timer');
    }

    public function decrementTimer()
    {
        if ($this->timeLeft > 0) {
            $this->timeLeft--;
        } else {
            $this->timeLeft = 0;
            $this->stopTimer();
            $this->nextQuestion();
        }
    }

    public function finishExam()
    {
        $this->stopTimer();
        $this->examCompleted = true;
        
        // Calculate score percentage
        $totalQuestions = count($this->questions);
        $scorePercentage = $totalQuestions > 0 ? round(($this->score / $totalQuestions) * 100) : 0;
        
        // Save exam results
        if (Auth::check()) {
            QuizSession::create([
                'user_id' => Auth::id(),
                'beruf' => $this->career,
                'session_type' => 'exam',
                'total_questions' => $totalQuestions,
                'correct_answers' => $this->score,
                'wrong_answers' => $totalQuestions - $this->score,
                'score_percentage' => $scorePercentage,
                'time_spent_seconds' => (60 * $totalQuestions) - $this->timeLeft,
                'completed_at' => now()
            ]);
        }

        $this->examResults = [
            'total' => $totalQuestions,
            'correct' => $this->score,
            'wrong' => $totalQuestions - $this->score,
            'percentage' => $scorePercentage,
            'passed' => $scorePercentage >= 90
        ];
    }

    public function render()
    {
        return view('livewire.exam-component', [
            'currentQuestion' => $this->questions[$this->currentQuestionIndex] ?? null,
            'progress' => count($this->questions) > 0 
                ? (($this->currentQuestionIndex + 1) / count($this->questions)) * 100 
                : 0,
        ]);
    }
}
