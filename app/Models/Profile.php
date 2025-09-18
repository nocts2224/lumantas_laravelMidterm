<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Profile extends Model
{
    public function student(){
        $this->hasOne(Student::class);
    }
}
