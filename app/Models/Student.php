<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 
        'date_of_birth', 'address', 'class_id', 'user_id'
    ];
    
    protected $casts = ['date_of_birth' => 'date'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
    
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
