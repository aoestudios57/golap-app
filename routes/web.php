<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Livewire\RegisterComponent;
use App\Livewire\HomeComponent;
use App\Livewire\QuizComponent;
use App\Livewire\StatisticsPage;
use App\Livewire\ExamComponent;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::get('/register', RegisterComponent::class)->name('register')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/', HomeComponent::class)->name('home');
    Route::get('/quiz/{mode}/{career?}', QuizComponent::class)->name('quiz');
    Route::get('/statistics', StatisticsPage::class)->name('statistics');
    Route::get('/exam/{career?}', ExamComponent::class)->name('exam');
    
    // New routes
    Route::get('/neue-pruefung/{career?}', \App\Livewire\NewExam::class)->name('new-exam');
    Route::get('/neues-quiz/{mode?}', \App\Livewire\NewQuiz::class)->name('new-quiz');
    Route::get('/neue-statistiken', \App\Livewire\NewStatistics::class)->name('new-statistics');
    
    // Fresh routes (completely redesigned)
    Route::get('/frische-pruefung/{career?}', \App\Livewire\FreshExam::class)->name('fresh-exam');
    Route::get('/frisches-quiz/{mode?}', \App\Livewire\FreshQuiz::class)->name('fresh-quiz');
});
