<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';  // ⭐ Tell it to use the 'classes' table
    
    protected $fillable = ['name', 'section', 'capacity', 'teacher_id'];
    
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
    
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'class_id');
    }
}
