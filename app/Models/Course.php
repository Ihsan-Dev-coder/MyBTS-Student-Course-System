<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name', 'teacher_name', 'field', 'description', 'file',
    ];

    // Course belongs to a Teacher
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_name', 'name');
    }

    // Course has many Assignments
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }
}