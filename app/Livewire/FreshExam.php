<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\Category;
use App\Models\QuestionAnswer;
use App\Models\QuizSession;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FreshExam extends Component
{
    public $career;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $currentQuestion = null;
    public $selectedAnswer = null;
    public $showResult = false;
    public $isCorrect = false;
    public $score = 0;
    public $totalQuestions = 0;
    public $timeLeft = 0; // Keep this to avoid errors during transition
    public $examCompleted = false;
    public $examStarted = false;
    public $examResults = [];
    public $progress = 0;
    public $correctAnswers = 0;
    public $wrongAnswers = 0;
    public $answers = [];


    public function mount($career = null)
    {
        $this->career = $career;
    }

    public function startExam($career)
    {
        $this->career = $career;
        $this->loadQuestions();
        $this->examStarted = true;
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
            return [
                'id' => $question->id,
                'frage' => $this->cleanText($question->frage),
                'antwort_a' => $this->cleanText($question->antwort_a),
                'antwort_b' => $this->cleanText($question->antwort_b),
                'antwort_c' => $this->cleanText($question->antwort_c),
                'antwort_d' => $this->cleanText($question->antwort_d),
                'richtige_antwort' => $question->richtige_antwort,
                'schwierigkeit' => $question->schwierigkeit,
                'category_id' => $question->category_id
            ];
        })->toArray();

        // Set first question
        if (!empty($this->questions)) {
            $this->currentQuestion = $this->questions[0];
            $this->prepareAnswers();
        }
    }

    public function selectAnswer($answerId)
    {
        if ($this->showResult || !$answerId) return;

        $this->selectedAnswer = $answerId;
        $this->showResult = true;

        // Check if answer is correct
        $this->isCorrect = strtolower($this->currentQuestion['richtige_antwort']) === strtolower($this->selectedAnswer);

        // Update score
        if ($this->isCorrect) {
            $this->score++;
            $this->correctAnswers++;
        } else {
            $this->wrongAnswers++;
        }

        // Save answer
        QuestionAnswer::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'question_id' => $this->currentQuestion['id'],
            ],
            [
                'answer_id' => $this->selectedAnswer,
                'is_correct' => $this->isCorrect,
            ]
        );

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
            $this->currentQuestion = $this->questions[$this->currentQuestionIndex];
            $this->prepareAnswers();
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
            'correct_answers' => $this->correctAnswers,
            'wrong_answers' => $this->wrongAnswers,
            'score_percentage' => $this->examResults['score_percentage'],
            'session_type' => 'pruefung'
        ]);
    }


    private function updateProgress()
    {
        $this->progress = $this->totalQuestions > 0 
            ? (($this->currentQuestionIndex) / $this->totalQuestions) * 100 
            : 0;
    }

    protected function prepareAnswers()
    {
        $this->answers = [];
        
        if (!$this->currentQuestion) {
            return;
        }
        
        // Prepare answers with proper cleaning
        $answerData = [
            'a' => [
                'text' => $this->currentQuestion['antwort_a'],
                'is_correct' => strtolower($this->currentQuestion['richtige_antwort']) === 'a'
            ],
            'b' => [
                'text' => $this->currentQuestion['antwort_b'],
                'is_correct' => strtolower($this->currentQuestion['richtige_antwort']) === 'b'
            ],
            'c' => [
                'text' => $this->currentQuestion['antwort_c'],
                'is_correct' => strtolower($this->currentQuestion['richtige_antwort']) === 'c'
            ],
            'd' => [
                'text' => $this->currentQuestion['antwort_d'],
                'is_correct' => strtolower($this->currentQuestion['richtige_antwort']) === 'd'
            ]
        ];
        
        // Only include non-empty answers
        foreach ($answerData as $key => $answer) {
            if (!empty($answer['text'])) {
                $this->answers[$key] = $answer;
            }
        }
    }

    private function cleanText($text)
    {
        if (empty($text)) {
            return '';
        }
        
        // Remove line breaks and extra spaces
        return preg_replace('/\s+/', ' ', trim($text ?? ''));
    }

    public function render()
    {
        // Check if user is on mobile device
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|iphone|ipad|mobile)/i', $userAgent);
        
        if ($isMobile) {
            return view('livewire.mobile.fresh-exam')->layout('layouts.mobile');
        }
        
        return view('livewire.fresh-exam');
    }
}
