<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UserStatistic;
use App\Models\QuizSession;
use App\Models\Question;
use Illuminate\Support\Facades\Auth;

class HomeComponent extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        // Lernfortschritt für jedes Berufsfeld berechnen
        $lernFortschritt = [];
        $berufe = ['betriebstechnik', 'applikationsentwicklung'];
        
        foreach ($berufe as $beruf) {
            $statistic = UserStatistic::where('user_id', $user->id)
                ->where('beruf', $beruf)
                ->first();
            
            if ($statistic) {
                $totalQuestions = Question::whereHas('category', function($query) use ($beruf) {
                    $query->where('beruf', $beruf);
                })->count();
                
                $answeredQuestions = $statistic->total_questions;
                $correctAnswers = $statistic->correct_answers;
                $bestScore = $statistic->best_score;
                
                $lernFortschritt[$beruf] = [
                    'total_questions' => $totalQuestions,
                    'answered_questions' => $answeredQuestions,
                    'correct_answers' => $correctAnswers,
                    'best_score' => $bestScore,
                    'progress_percentage' => $totalQuestions > 0 ? ($answeredQuestions / $totalQuestions) * 100 : 0,
                    'accuracy_percentage' => $answeredQuestions > 0 ? ($correctAnswers / $answeredQuestions) * 100 : 0,
                ];
            } else {
                // Wenn keine Statistik existiert, alle Fragen aus dem Berufsfeld zählen
                $totalQuestions = Question::whereHas('category', function($query) use ($beruf) {
                    $query->where('beruf', $beruf);
                })->count();
                
                $lernFortschritt[$beruf] = [
                    'total_questions' => $totalQuestions,
                    'answered_questions' => 0,
                    'correct_answers' => 0,
                    'best_score' => 0,
                    'progress_percentage' => 0,
                    'accuracy_percentage' => 0,
                ];
            }
        }
        
        // Prüfungsberechnung für jedes Berufsfeld
        $pruefungsStatus = [];
        
        foreach ($berufe as $beruf) {
            $bestScore = UserStatistic::where('user_id', $user->id)
                ->where('beruf', $beruf)
                ->max('best_score') ?? 0;
            
            $recentExams = QuizSession::where('user_id', $user->id)
                ->where('session_type', 'pruefung')
                ->where('beruf', $beruf)
                ->orderBy('completed_at', 'desc')
                ->take(20)
                ->get();
            
            $consecutivePassed = $this->getConsecutivePassedExams($recentExams);
            
            $pruefungsStatus[$beruf] = [
                'best_score' => $bestScore,
                'is_ready' => $consecutivePassed >= 20,
                'consecutive_passed' => $consecutivePassed,
                'recent_exams_count' => $recentExams->count(),
            ];
        }
        
        // Categories laden
        $categories = \App\Models\Category::all();
        
        // Check if user is on mobile device
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|iphone|ipad|mobile)/i', $userAgent);
        
        if ($isMobile) {
            return view('livewire.mobile.home-component', [
                'user' => $user,
                'lernFortschritt' => $lernFortschritt,
                'pruefungsStatus' => $pruefungsStatus,
                'categories' => $categories,
            ])->layout('layouts.mobile')->title('Dashboard');
        }
        
        // Use original desktop layout
        return view('livewire.home-component', [
            'user' => $user,
            'lernFortschritt' => $lernFortschritt,
            'pruefungsStatus' => $pruefungsStatus,
            'categories' => $categories,
        ])->layout('layouts.app')->title('Dashboard');
    }
    
    private function getConsecutivePassedExams($recentExams)
    {
        $consecutive = 0;
        
        foreach ($recentExams as $exam) {
            if ($exam->score_percentage >= 90) {
                $consecutive++;
            } else {
                break;
            }
        }
        
        return $consecutive;
    }
}
