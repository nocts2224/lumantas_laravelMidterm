<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Course;

class Enrollment extends Model
{
    public function student(){
        $this->belongsTo(Student::class);
    }

    public function course(){
        $this->belongsTo(Course::class);
    }
}
