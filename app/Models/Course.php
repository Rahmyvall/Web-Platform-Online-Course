<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory,SoftDeletes;
    
    protected $fillable = [
        'name',
        'slug',
        'path_trailer',
        'about',
        'category_id',
        'teacher_id',
        'thumbnail',
    ];

    protected $casts = [
        'course_keypoints' => 'array',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

        public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

   // Courses.php
    public function course_videos()
    {
        return $this->hasMany(CourseVideo::class, 'course_id');
    }

    public function course_keypoints()
    {
        return $this->hasMany(CourseKeypoint::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_students', 'course_id', 'user_id')
            ->withTimestamps();
    }

    
}