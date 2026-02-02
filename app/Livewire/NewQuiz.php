<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\Category;
use App\Models\QuestionAnswer;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class NewQuiz extends Component
{
    public $mode = 'lernen';
    public $selectedBeruf = null;
    public $selectedCategories = [];
    public $categories = [];
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $currentQuestion = 1;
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
    public $currentAnswers = [];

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
        
        // Set first question
        if ($this->questions->isNotEmpty()) {
            $this->currentQuestion = $this->questions->first();
            // Clean up the question text
            $this->currentQuestion->frage = preg_replace('/\s+/', ' ', trim($this->currentQuestion->frage));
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
        $question = $this->questions[$this->currentQuestionIndex] ?? $this->currentQuestion;
        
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
            $this->currentQuestion = $this->questions[$this->currentQuestionIndex] ?? null;
            // Clean up the question text
            if ($this->currentQuestion) {
                $this->currentQuestion->frage = preg_replace('/\s+/', ' ', trim($this->currentQuestion->frage));
            }
            $this->prepareAnswers();
        }
    }

    public function finishQuiz()
    {
        $this->showResult = true;
        
        // Save quiz session
        \App\Models\QuizSession::create([
            'user_id' => Auth::id(),
            'beruf' => $this->selectedBeruf,
            'score' => $this->correctAnswers,
            'total_questions' => $this->totalQuestions,
            'score_percentage' => round(($this->correctAnswers / $this->totalQuestions) * 100, 2),
            'session_type' => $this->mode
        ]);
    }

    public function restartQuiz()
    {
        $this->reset(['questions', 'currentQuestionIndex', 'currentQuestion', 'selectedAnswer', 'showAnswer', 'score', 'correctAnswers', 'wrongAnswers', 'quizStarted', 'showResult', 'currentAnswers']);
        $this->startQuiz();
    }

    protected function prepareAnswers()
    {
        $this->currentAnswers = [];
        
        if (!$this->currentQuestion) {
            return;
        }
        
        $answers = [
            'a' => $this->currentQuestion->antwort_a,
            'b' => $this->currentQuestion->antwort_b,
            'c' => $this->currentQuestion->antwort_c,
            'd' => $this->currentQuestion->antwort_d
        ];
        
        foreach ($answers as $key => $answer) {
            // Clean up the answer text - remove line breaks and extra spaces
            $cleanAnswer = preg_replace('/\s+/', ' ', trim($answer ?? ''));
            
            if (!empty($cleanAnswer)) {
                $this->currentAnswers[$key] = $cleanAnswer;
            }
        }
    }

    public function render()
    {
        return view('livewire.new-quiz');
    }
}
