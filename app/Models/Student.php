<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Profile;

class Student extends Model
{

    use HasFactory;

    public $fillable = 'id, name, email';

    public function profile(){
        $this->hasOne(Profile::class);
    }

    public function enrollments(){
        $this->hasMany(Enrollment::class);
    }

    public function course(){
        $this->belongsTo(Course::class);
    }
}
