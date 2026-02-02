<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuizSession;
use App\Models\QuestionAnswer;
use App\Models\UserStatistic;
use Illuminate\Support\Facades\Auth;

class QuizComponent extends Component
{
    public $mode;
    public $categories = [];
    public $selectedBeruf;
    public $selectedCategory = null;
    public $selectedCategories = [];
    public $allCategoriesSelected = false;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $selectedAnswer = null;
    public $score = 0;
    public $quizStarted = false;
    public $quizCompleted = false;
    public $startTime;
    public $sessionData = [];
    public $showResult = false;
    public $currentQuestion = 1;
    public $totalQuestions = 10;
    public $correctAnswers = 0;
    public $wrongAnswers = 0;
    public $scorePercentage = 0;
    public $timeLeft = 60;
    public $timeTaken = '0:00';
    public $showAnswer = false;
    public $question;
    public $currentAnswers = [];

    public function mount($mode = 'lernen')
    {
        $this->mode = $mode;
        $this->categories = Category::all();
        $this->selectedAnswer = null;
    }

    public function selectBeruf($beruf)
    {
        $this->selectedBeruf = $beruf;
        $this->selectedCategories = [];
        $this->allCategoriesSelected = false;
    }

    public function toggleCategory($categoryId)
    {
        if (in_array($categoryId, $this->selectedCategories)) {
            $this->selectedCategories = array_diff($this->selectedCategories, [$categoryId]);
        } else {
            $this->selectedCategories[] = $categoryId;
        }
        
        $this->allCategoriesSelected = count($this->selectedCategories) === $this->categories->where('beruf', $this->selectedBeruf)->count();
    }

    public function toggleAllCategories()
    {
        if ($this->allCategoriesSelected) {
            $this->selectedCategories = [];
            $this->allCategoriesSelected = false;
        } else {
            $this->selectedCategories = $this->categories->where('beruf', $this->selectedBeruf)->pluck('id')->toArray();
            $this->allCategoriesSelected = true;
        }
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
        $this->currentQuestion = 1;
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
        
        // Set first question for mobile view
        if ($this->questions->isNotEmpty()) {
            $this->question = $this->questions->first();
            $this->prepareAnswers();
        }
    }

    public function selectCategory($categoryId)
    {
        $this->selectedCategory = $categoryId;
        $this->selectedBeruf = $this->categories->find($categoryId)->beruf;
        $this->selectedCategories = [$categoryId];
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
        $question = $this->questions[$this->currentQuestionIndex] ?? $this->question;
        
        // Check if the selected answer is correct
        $isCorrect = strtolower($question->richtige_antwort) === strtolower($this->selectedAnswer);

        if ($isCorrect) {
            $this->score++;
            $this->correctAnswers++;
        } else {
            $this->wrongAnswers++;
        }

        // Save answer
        QuestionAnswer::create([
            'user_id' => Auth::id(),
            'question_id' => $question->id,
            'answer_id' => $this->selectedAnswer,
            'is_correct' => $isCorrect,
        ]);
    }

    public function nextQuestion()
    {
        $this->currentQuestionIndex++;
        $this->currentQuestion++;
        $this->selectedAnswer = null;
        $this->showAnswer = false;

        if ($this->currentQuestionIndex >= $this->questions->count()) {
            $this->finishQuiz();
        } else {
            $this->question = $this->questions[$this->currentQuestionIndex] ?? null;
            $this->prepareAnswers();
        }
    }
    
    protected function prepareAnswers()
    {
        $this->currentAnswers = [];
        
        if (!$this->question) {
            return;
        }
        
        $answers = [
            'a' => $this->question->antwort_a,
            'b' => $this->question->antwort_b,
            'c' => $this->question->antwort_c,
            'd' => $this->question->antwort_d
        ];
        
        foreach ($answers as $key => $answer) {
            if (!empty($answer)) {
                $this->currentAnswers[$key] = $answer;
            }
        }
    }

    public function finishQuiz()
    {
        $this->showResult = true;
        $this->quizCompleted = true;
        
        $total = $this->correctAnswers + $this->wrongAnswers;
        $this->scorePercentage = $total > 0 ? round(($this->correctAnswers / $total) * 100, 1) : 0;
        
        $endTime = now();
        $duration = $endTime->diffInSeconds($this->startTime);
        $minutes = floor($duration / 60);
        $seconds = $duration % 60;
        $this->timeTaken = "{$minutes}:{$seconds}";

        // Save session
        QuizSession::create([
            'user_id' => Auth::id(),
            'beruf' => $this->selectedBeruf,
            'session_type' => $this->mode,
            'total_questions' => $this->totalQuestions,
            'correct_answers' => $this->correctAnswers,
            'wrong_answers' => $this->wrongAnswers,
            'score_percentage' => $this->scorePercentage,
            'started_at' => $this->startTime,
            'completed_at' => $endTime,
        ]);
    }

    public function restartQuiz()
    {
        $this->reset([
            'quizStarted', 'showResult', 'currentQuestion', 'currentQuestionIndex',
            'selectedAnswer', 'score', 'correctAnswers', 'wrongAnswers',
            'scorePercentage', 'showAnswer', 'question', 'questions'
        ]);
        $this->startQuiz();
    }

    public function render()
    {
        // Check if user is on mobile device
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|iphone|ipad|mobile)/i', $userAgent);
        
        if ($isMobile) {
            return view('livewire.mobile.quiz-component')->layout('layouts.mobile')->title('Quiz - ' . ucfirst($this->mode));
        }
        
        // Use original desktop layout
        return view('livewire.quiz-component')->layout('layouts.app')->title('Quiz - ' . ucfirst($this->mode));
    }
}
