<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\Category;
use App\Models\QuestionAnswer;
use App\Models\QuizSession;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FreshQuiz extends Component
{
    public $mode = 'lernen';
    public $selectedBeruf = null;
    public $selectedCategories = [];
    public $categories = [];
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $currentQuestion = null;
    public $selectedAnswer = null;
    public $showAnswer = false;
    public $isCorrect = false;
    public $score = 0;
    public $correctAnswers = 0;
    public $wrongAnswers = 0;
    public $totalQuestions = 0;
    public $quizStarted = false;
    public $showResult = false;
    public $startTime;
    public $answers = [];

    public function mount($mode = 'lernen')
    {
        $this->mode = $mode;
        $this->categories = Category::all();
        $this->selectedAnswer = null;
    }

    public function startQuiz()
    {
        if (!$this->selectedBeruf) {
            return;
        }

        $this->quizStarted = true;
        $this->startTime = now();
        $this->showResult = false;
        $this->currentQuestionIndex = 0;
        $this->selectedAnswer = null;
        $this->showAnswer = false;
        $this->score = 0;
        $this->correctAnswers = 0;
        $this->wrongAnswers = 0;
        
        if ($this->mode === 'pruefung') {
            // Prüfung: 15-20 Fragen aus gewählter Kategorie
            $categoryId = $this->selectedCategories[0];
            $beruf = $this->categories->find($categoryId)->beruf;
            
            $answeredQuestionIds = QuestionAnswer::where('user_id', Auth::id())
                ->where('created_at', '>=', now()->subHours(24))
                ->pluck('question_id')
                ->toArray();
            
            $query = Question::whereHas('category', function($query) use ($beruf) {
                $query->where('beruf', $beruf);
            })->whereNotIn('id', $answeredQuestionIds);
            
            $questionCount = rand(15, 20);
            $this->questions = $query->inRandomOrder()->limit($questionCount)->get();
            $this->totalQuestions = $questionCount;
        } else {
            // Lernen: Unbegrenzte Fragen aus gewähltem Berufsfeld und Kategorien
            if (empty($this->selectedCategories)) {
                $this->selectedCategories = [$this->categories->where('beruf', $this->selectedBeruf)->first()->id];
            }
            
            $categoryId = $this->selectedCategories[0];
            $beruf = $this->categories->find($categoryId)->beruf;
            
            $answeredQuestionIds = QuestionAnswer::where('user_id', Auth::id())
                ->where('created_at', '>=', $this->startTime)
                ->pluck('question_id')
                ->toArray();

            $this->questions = Question::whereHas('category', function($query) use ($beruf) {
                $query->where('beruf', $beruf);
            })->whereNotIn('id', $answeredQuestionIds)
            ->inRandomOrder()
            ->limit(10)
            ->get();
            
            $this->totalQuestions = 10;
        }
        
        // Set first question
        if ($this->questions->isNotEmpty()) {
            $this->currentQuestion = $this->questions->first();
            $this->prepareAnswers();
        }
    }

    public function selectAnswer($answerKey)
    {
        $this->selectedAnswer = $answerKey;
    }

    public function submitAnswer()
    {
        if ($this->selectedAnswer === null) {
            return;
        }

        $this->showAnswer = true;
        
        // Check if the selected answer is correct
        $this->isCorrect = strtolower($this->currentQuestion->richtige_antwort) === strtolower($this->selectedAnswer);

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
                'question_id' => $this->currentQuestion->id,
            ],
            [
                'answer_id' => $this->selectedAnswer,
                'is_correct' => $this->isCorrect,
            ]
        );
    }

    public function nextQuestion()
    {
        $this->currentQuestionIndex++;
        $this->selectedAnswer = null;
        $this->showAnswer = false;
        $this->isCorrect = false;

        if ($this->currentQuestionIndex >= $this->questions->count()) {
            $this->finishQuiz();
        } else {
            $this->currentQuestion = $this->questions[$this->currentQuestionIndex];
            $this->prepareAnswers();
        }
    }

    public function finishQuiz()
    {
        $this->showResult = true;
        
        // Save quiz session
        QuizSession::create([
            'user_id' => Auth::id(),
            'beruf' => $this->selectedBeruf,
            'score' => $this->correctAnswers,
            'total_questions' => $this->totalQuestions,
            'correct_answers' => $this->correctAnswers,
            'wrong_answers' => $this->wrongAnswers,
            'score_percentage' => round(($this->correctAnswers / $this->totalQuestions) * 100, 2),
            'session_type' => $this->mode
        ]);
    }

    public function restartQuiz()
    {
        $this->reset(['questions', 'currentQuestionIndex', 'currentQuestion', 'selectedAnswer', 'showAnswer', 'score', 'correctAnswers', 'wrongAnswers', 'quizStarted', 'showResult', 'answers']);
        $this->startQuiz();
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
                'text' => $this->cleanText($this->currentQuestion->antwort_a),
                'is_correct' => strtolower($this->currentQuestion->richtige_antwort) === 'a'
            ],
            'b' => [
                'text' => $this->cleanText($this->currentQuestion->antwort_b),
                'is_correct' => strtolower($this->currentQuestion->richtige_antwort) === 'b'
            ],
            'c' => [
                'text' => $this->cleanText($this->currentQuestion->antwort_c),
                'is_correct' => strtolower($this->currentQuestion->richtige_antwort) === 'c'
            ],
            'd' => [
                'text' => $this->cleanText($this->currentQuestion->antwort_d),
                'is_correct' => strtolower($this->currentQuestion->richtige_antwort) === 'd'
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
            return view('livewire.mobile.fresh-quiz')->layout('layouts.mobile');
        }
        
        return view('livewire.fresh-quiz');
    }
}
