<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Course extends Model
{
    public function students(){
        $this->hasMany(Student::class);
    }


}
