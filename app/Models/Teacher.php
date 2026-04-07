<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'name', 'description', 'image', 'user_id',
    ];

    // Teacher belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Teacher has many Courses
    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_name', 'name');
    }
}