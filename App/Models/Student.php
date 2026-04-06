<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StudentSubject; 

class Student extends Model{
    protected $fillable = ['name', 'email', 'age', 'profile',];

    public function subjects(){
        return $this->hasMany(StudentSubject::class);
    }
}