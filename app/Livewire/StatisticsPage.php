<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\QuizSession;
use App\Models\UserStatistic;
use Illuminate\Support\Facades\Auth;

class StatisticsPage extends Component
{
    public $totalQuestions = 0;
    public $correctAnswers = 0;
    public $successRate = 0;
    public $professionStats = [];
    public $recentSessions = [];

    public function mount()
    {
        $this->loadStatistics();
    }

    private function loadStatistics()
    {
        $user = Auth::user();
        
        // Load user statistics
        $stats = UserStatistic::where('user_id', $user->id)->get();
        
        $this->totalQuestions = $stats->sum('total_questions');
        $this->correctAnswers = $stats->sum('correct_answers');
        
        if ($this->totalQuestions > 0) {
            $this->successRate = round(($this->correctAnswers / $this->totalQuestions) * 100, 1);
        }
        
        // Prepare profession statistics
        $this->professionStats = $stats->map(function($stat) {
            $scorePercentage = $stat->total_questions > 0 
                ? round(($stat->correct_answers / $stat->total_questions) * 100, 1)
                : 0;
                
            return (object)[
                'beruf' => $stat->beruf,
                'total_questions' => $stat->total_questions,
                'correct_answers' => $stat->correct_answers,
                'wrong_answers' => $stat->wrong_answers,
                'score_percentage' => $scorePercentage
            ];
        });
        
        // Load recent sessions
        $this->recentSessions = QuizSession::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->orderBy('completed_at', 'desc')
            ->limit(10)
            ->get();
    }

    public function render()
    {
        // Check if user is on mobile device
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|iphone|ipad|mobile)/i', $userAgent);
        
        if ($isMobile) {
            return view('livewire.mobile.statistics-page')
                ->layout('layouts.mobile')->title('Statistiken');
        }
        
        // Use original desktop layout
        return view('livewire.statistics-page')
            ->layout('layouts.app')->title('Statistiken');
    }
}
