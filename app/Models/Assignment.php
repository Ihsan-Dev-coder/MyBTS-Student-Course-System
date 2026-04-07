<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'title', 'description', 'file_path',
        'course_id', 'teacher_name', 'due_date',
    ];

    // Assignment belongs to a Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}