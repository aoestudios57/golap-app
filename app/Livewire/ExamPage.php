<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Question;
use App\Models\Category;
use App\Models\User;
use App\Models\QuizSession;
use Illuminate\Support\Facades\Auth;

class ExamPage extends Component
{
    public $selectedCareer = null;
    public $bestScores = [];

    public function mount()
    {
        $this->loadBestScores();
    }

    public function loadBestScores()
    {
        $user = Auth::user();
        
        $this->bestScores = [
            'betriebstechnik' => QuizSession::where('user_id', $user->id)
                ->where('beruf', 'betriebstechnik')
                ->where('session_type', 'pruefung')
                ->max('score_percentage'),
            'applikationsentwicklung' => QuizSession::where('user_id', $user->id)
                ->where('beruf', 'applikationsentwicklung')
                ->where('session_type', 'pruefung')
                ->max('score_percentage'),
        ];
    }

    public function selectCareer($career)
    {
        $this->selectedCareer = $career;
    }

    public function startExam()
    {
        if (!$this->selectedCareer) {
            return;
        }

        // Redirect to quiz component with exam mode and selected career
        return redirect()->route('quiz', ['mode' => 'pruefung', 'career' => $this->selectedCareer]);
    }

    public function render()
    {
        return view('livewire.exam-page');
    }
}
