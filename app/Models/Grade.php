<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'user_id', 'course_id', 'assignment_id', 'quiz_id', 
        'score', 'total_points', 'grade_letter', 'comments'
    ];

    protected $casts = [
        'score' => 'float',
        'total_points' => 'float'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function calculateGradeLetter()
    {
        $percentage = ($this->score / $this->total_points) * 100;
        
        if ($percentage >= 90) return 'A';
        if ($percentage >= 80) return 'B';
        if ($percentage >= 70) return 'C';
        if ($percentage >= 60) return 'D';
        return 'F';
    }
}