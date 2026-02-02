<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'frage',
        'antwort_a',
        'antwort_b',
        'antwort_c',
        'antwort_d',
        'richtige_antwort',
        'schwierigkeit',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function questionAnswers()
    {
        return $this->hasMany(QuestionAnswer::class);
    }

    /**
     * Get the answers for the question in the format expected by the quiz component
     */
    public function getAnswersAttribute()
    {
        $answers = [];
        
        if ($this->antwort_a) {
            $answers[] = (object)[
                'id' => 'a',
                'answer_text' => $this->antwort_a,
                'is_correct' => $this->richtige_antwort === 'a'
            ];
        }
        
        if ($this->antwort_b) {
            $answers[] = (object)[
                'id' => 'b',
                'answer_text' => $this->antwort_b,
                'is_correct' => $this->richtige_antwort === 'b'
            ];
        }
        
        if ($this->antwort_c) {
            $answers[] = (object)[
                'id' => 'c',
                'answer_text' => $this->antwort_c,
                'is_correct' => $this->richtige_antwort === 'c'
            ];
        }
        
        if ($this->antwort_d) {
            $answers[] = (object)[
                'id' => 'd',
                'answer_text' => $this->antwort_d,
                'is_correct' => $this->richtige_antwort === 'd'
            ];
        }
        
        return $answers;
    }
}
