<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'quiz_id', 'question_text', 'question_type', 'options', 
        'correct_answer', 'points'
    ];

    protected $casts = [
        'options' => 'array'
    ];

    const TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    const TYPE_TRUE_FALSE = 'true_false';
    const TYPE_ESSAY = 'essay';

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}