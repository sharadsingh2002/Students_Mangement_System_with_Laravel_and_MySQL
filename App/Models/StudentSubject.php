<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubject extends Model
{
    protected $table = 'students_subjects';

    protected $fillable = ['student_id', 'subject', 'marks'];

    public $timestamps = false;

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
