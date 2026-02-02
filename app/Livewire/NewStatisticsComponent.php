<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\QuizSession;
use App\Models\UserStatistic;
use Illuminate\Support\Facades\Auth;

class NewStatisticsComponent extends Component
{
    public $selectedBeruf = 'all';
    public $statistics = [];
    public $recentSessions = [];
    public $recentActivities = [];
    public $berufe = [];
    public $topCategories = [];

    public function mount()
    {
        $this->loadStatistics();
        $this->loadRecentSessions();
        $this->loadBerufe();
        $this->loadRecentActivities();
        $this->loadTopCategories();
    }

    public function updatedSelectedBeruf()
    {
        $this->loadStatistics();
        $this->loadRecentSessions();
        $this->loadTopCategories();
    }

    private function loadStatistics()
    {
        $query = UserStatistic::where('user_id', Auth::id());
        
        if ($this->selectedBeruf !== 'all') {
            $query->where('beruf', $this->selectedBeruf);
        }
        
        $this->statistics = $query->get();
    }

    private function loadRecentSessions()
    {
        $query = QuizSession::where('user_id', Auth::id())
            ->orderBy('completed_at', 'desc')
            ->limit(10);
            
        if ($this->selectedBeruf !== 'all') {
            $query->where('beruf', $this->selectedBeruf);
        }
        
        $this->recentSessions = $query->get();
    }

    private function loadBerufe()
    {
        $this->berufe = UserStatistic::where('user_id', Auth::id())
            ->distinct()
            ->pluck('beruf')
            ->filter()
            ->values();
    }

    private function loadRecentActivities()
    {
        $activities = [];
        
        // Füge Quiz-Sessions als Aktivitäten hinzu
        $sessions = QuizSession::where('user_id', Auth::id())
            ->orderBy('completed_at', 'desc')
            ->limit(5)
            ->get();
            
        foreach ($sessions as $session) {
            $activities[] = (object)[
                'type' => 'quiz_completed',
                'description' => 'Quiz ' . ucfirst($session->beruf) . ' abgeschlossen: ' . 
                               $session->correct_answers . ' von ' . $session->total_questions . ' richtig',
                'created_at' => $session->completed_at
            ];
        }
        
        $this->recentActivities = collect($activities);
    }

    private function loadTopCategories()
    {
        $this->topCategories = collect();
        
        // Get top performing categories based on quiz sessions
        $sessions = QuizSession::where('user_id', Auth::id())
            ->whereNotNull('completed_at')
            ->selectRaw('beruf, AVG(score_percentage) as avg_score, COUNT(*) as session_count')
            ->groupBy('beruf')
            ->orderBy('avg_score', 'desc')
            ->limit(5)
            ->get();
            
        foreach ($sessions as $session) {
            $this->topCategories->push((object)[
                'name' => ucfirst($session->beruf),
                'correct_answers' => round($session->avg_score, 1)
            ]);
        }
    }

    public function getTotalQuestions()
    {
        return $this->statistics->sum('total_questions');
    }

    public function getTotalCorrect()
    {
        return $this->statistics->sum('correct_answers');
    }

    public function getTotalWrong()
    {
        return $this->statistics->sum('wrong_answers');
    }

    public function getAverageScore()
    {
        $total = $this->statistics->sum('total_questions');
        if ($total == 0) return 0;
        
        $correct = $this->statistics->sum('correct_answers');
        return round(($correct / $total) * 100, 1);
    }

    public function render()
    {
        return view('livewire.new-statistics-component')
            ->layout('layouts.app');
    }
}
