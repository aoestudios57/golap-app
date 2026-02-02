<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'beruf',
        'session_type',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'score_percentage',
        'time_spent_seconds',
        'completed_at',
    ];

    protected $casts = [
        'score_percentage' => 'float',
        'time_spent_seconds' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
