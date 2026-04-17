<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'title', 'description', 'order', 'duration', 'is_free'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function video()
    {
        return $this->hasOne(Video::class);
    }

    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }
}