<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\QuizSession;
use App\Models\QuestionAnswer;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NewStatistics extends Component
{
    public $selectedPeriod = 'week';
    public $selectedCareer = 'all';
    public $stats = [];
    public $recentSessions = [];
    public $categoryStats = [];
    public $progressData = [];
    public $bestScores = [];

    public function mount()
    {
        $this->loadStatistics();
    }

    public function updatedSelectedPeriod()
    {
        $this->loadStatistics();
    }

    public function updatedSelectedCareer()
    {
        $this->loadStatistics();
    }

    private function loadStatistics()
    {
        $user = Auth::user();
        
        // Calculate date range based on selected period
        $startDate = $this->getStartDate();
        
        // Overall statistics
        $query = QuizSession::where('user_id', $user->id)
            ->where('created_at', '>=', $startDate);
        
        if ($this->selectedCareer !== 'all') {
            $query->where('beruf', $this->selectedCareer);
        }
        
        $sessions = $query->get();
        
        $this->stats = [
            'total_sessions' => $sessions->count(),
            'total_questions' => $sessions->sum('total_questions'),
            'correct_answers' => $sessions->sum('score'),
            'average_score' => $sessions->avg('score_percentage'),
            'best_score' => $sessions->max('score_percentage'),
            'passed_exams' => $sessions->where('session_type', 'pruefung')->where('score_percentage', '>=', 90)->count(),
            'total_exams' => $sessions->where('session_type', 'pruefung')->count(),
        ];
        
        // Recent sessions
        $this->recentSessions = QuizSession::where('user_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->when($this->selectedCareer !== 'all', function($query) {
                return $query->where('beruf', $this->selectedCareer);
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // Category statistics
        $this->loadCategoryStats($startDate);
        
        // Progress data for charts
        $this->loadProgressData($startDate);
        
        // Best scores by career
        $this->loadBestScores();
    }

    private function getStartDate()
    {
        switch ($this->selectedPeriod) {
            case 'week':
                return Carbon::now()->subWeek();
            case 'month':
                return Carbon::now()->subMonth();
            case 'quarter':
                return Carbon::now()->subQuarter();
            case 'year':
                return Carbon::now()->subYear();
            default:
                return Carbon::now()->subWeek();
        }
    }

    private function loadCategoryStats($startDate)
    {
        $user = Auth::user();
        
        $categoryStats = Category::with(['questions.questionAnswers' => function($query) use ($user, $startDate) {
            $query->where('user_id', $user->id)
                  ->where('created_at', '>=', $startDate);
        }])->get();
        
        $this->categoryStats = $categoryStats->map(function($category) {
            $totalAnswers = $category->questions->flatMap->questionAnswers->count();
            $correctAnswers = $category->questions->flatMap->questionAnswers->where('is_correct', true)->count();
            
            return [
                'name' => $category->name,
                'beruf' => $category->beruf,
                'total_answers' => $totalAnswers,
                'correct_answers' => $correctAnswers,
                'accuracy' => $totalAnswers > 0 ? round(($correctAnswers / $totalAnswers) * 100, 2) : 0,
            ];
        })->sortByDesc('accuracy');
    }

    private function loadProgressData($startDate)
    {
        $user = Auth::user();
        
        $sessions = QuizSession::where('user_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->when($this->selectedCareer !== 'all', function($query) {
                return $query->where('beruf', $this->selectedCareer);
            })
            ->orderBy('created_at')
            ->get();
        
        $this->progressData = $sessions->map(function($session) {
            return [
                'date' => $session->created_at->format('d.m.Y'),
                'score' => $session->score_percentage,
                'type' => $session->session_type,
            ];
        });
    }

    private function loadBestScores()
    {
        $user = Auth::user();
        
        $this->bestScores = [
            'betriebstechnik' => QuizSession::where('user_id', $user->id)
                ->where('beruf', 'betriebstechnik')
                ->where('session_type', 'pruefung')
                ->max('score_percentage') ?? 0,
            'applikationsentwicklung' => QuizSession::where('user_id', $user->id)
                ->where('beruf', 'applikationsentwicklung')
                ->where('session_type', 'pruefung')
                ->max('score_percentage') ?? 0,
        ];
    }

    public function render()
    {
        // Check if user is on mobile device
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|iphone|ipad|mobile)/i', $userAgent);
        
        if ($isMobile) {
            return view('livewire.mobile.new-statistics')->layout('layouts.mobile');
        }
        
        return view('livewire.new-statistics');
    }
}
