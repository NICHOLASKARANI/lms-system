<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'lesson_id', 'title', 'url', 'duration', 'description'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}